# Exposé Technique — Partie Étudiant 2 : Architecture Backend, Authentification, Règles de Gestion & Sécurité

> **Note** : Ce fichier est placé volontairement **en dehors du dépôt Git** (`Projet_mongodb_bdd/`) afin de rester personnel pour ta préparation de soutenance et ne pas être envoyé sur GitHub.

---

## 1. Introduction : Quel était mon rôle dans le projet ?

Dans ce projet Master 1 de plateforme de gestion de formations en ligne, le travail a été réparti en 3 rôles complémentaires :
- **Étudiant 1 (Dibi)** : Modélisation MongoDB (`ecole_formation`), validation `$jsonSchema`, script de peuplement (`100` étudiants, `20` formateurs, `30` formations, `250` inscriptions, `121` comptes), pipelines d'agrégation et analyse de performance des index (`COLLSCAN` vs `IXSCAN`).
- **Étudiant 2 (Moi)** : Architecture applicative du **Backend** en **Node.js / Express**, authentification sécurisée, contrôle d'accès par rôles (**RBAC**), implémentation de toutes les **règles de gestion** et sécurisation complète de l'API (XSS, injections NoSQL, brute-force).
- **Étudiant 3** : Interface utilisateur (HTML/CSS/JS), tableaux de bord, graphiques statistiques, tests fonctionnels et documentation.

L'objectif de ma partie est de servir de **couche métier et de sécurité** entre l'interface utilisateur (Étudiant 3) et la base MongoDB (Étudiant 1) : aucune requête ne doit atteindre la base sans être authentifiée, autorisée, nettoyée et validée.

---

## 2. Architecture du Backend (Architecture en couches)

Nous avons choisi **Node.js + Express** avec le **driver officiel `mongodb`** (sans Mongoose) afin de garder un contrôle total sur les requêtes MongoDB et d'être 100 % cohérents avec les scripts `mongosh` de l'Étudiant 1.

Le code suit une **architecture en 4 couches** claire et maintenable :

```text
Requête HTTP (Client / Front)
   │
   ▼
1. Middlewares globaux (src/app.js)
   │  Helmet (en-têtes HTTP) -> CORS -> JSON limit 100kb -> sanitizeRequest (NoSQL) -> RateLimiter
   ▼
2. Routes (src/routes/*.routes.js)
   │  Vérifie l'authentification (authenticate) et le rôle (authorize)
   ▼
3. Contrôleurs (src/controllers/*.controller.js)
   │  Récupère req.body / req.params / req.query, appelle le Service, renvoie la réponse JSON
   ▼
4. Services (src/services/*.service.js)
   │  Applique les règles de gestion, valide les données (validators.js) et interroge MongoDB
   ▼
Base de données MongoDB (ecole_formation)
```

### Pourquoi cette séparation ?
- **Séparation des responsabilités** : si on change une règle métier (ex. capacité max), on ne touche qu'au *Service*, pas à la route HTTP.
- **Testabilité** : les *Services* peuvent être testés unitairement avec une base mockée en mémoire (`tests/helpers/mockDb.js`) sans dépendre du serveur HTTP.
- **Gestion centralisée des erreurs** : toutes les erreurs passent par `asyncHandler` puis `errorHandler` (`src/middlewares/error.middleware.js`), qui distingue les erreurs métier (`AppError` 400/401/403/404/409) des erreurs MongoDB (code `11000` pour violation d'index unique).

---

## 3. Authentification et Contrôle d'Accès par Rôles (RBAC)

### A. Chiffrement des mots de passe (`bcryptjs`)
- Les mots de passe ne sont **jamais stockés en clair**, ni renvoyés dans les réponses API (exclusion systématique `{ projection: { motDePasse: 0 } }`).
- Ils sont hachés avec **`bcryptjs`** (`12` rounds lors de l'inscription via l'API) et vérifiés via `bcrypt.compare()`, compatible avec les comptes déjà générés par le script de peuplement de Dibi (`$2b$`, coût 10).

### B. Jetons JWT + Cookie `httpOnly`
Lors de la connexion (`POST /api/auth/login`) ou de l'inscription (`POST /api/auth/register`) :
1. Le serveur génère un **JSON Web Token (JWT)** signé avec `JWT_SECRET` contenant `{ sub: userId, role, email }` avec une expiration (`24h`).
2. Le jeton est envoyé **à la fois** :
   - dans un **cookie `httpOnly`** (`sameSite: 'lax'`, `secure: true` en production) → protégé contre le vol de session par JavaScript (XSS) ;
   - dans le corps JSON (`token`) → pratique pour les appels API / tests `Bearer <token>`.
3. Le middleware `authenticate` (`src/middlewares/auth.middleware.js`) vérifie le JWT sur toutes les routes privées, recharge l'utilisateur depuis MongoDB et bloque les comptes `inactif`.

### C. Matrice des droits (RBAC - `src/middlewares/role.middleware.js`)

| Action / Ressource | `admin` | `formateur` | `etudiant` |
| :--- | :---: | :---: | :---: |
| Gérer les comptes (`/api/users`) | Oui | Non (403) | Non (403) |
| Lister tous les étudiants | Oui | Oui | Non (403) |
| Consulter un profil étudiant | Oui | Oui | **Uniquement le sien** (`refId`) |
| Créer / Modifier / Supprimer étudiant, formateur, formation | Oui | Non (403) | Non (403) |
| Lister / Consulter formations et formateurs | Oui | Oui | Oui |
| S'inscrire à une formation | Oui | Non | **Uniquement pour soi-même** |
| Annuler une inscription | Oui | Non | **Uniquement la sienne** |
| Attribuer / modifier une note | Oui | **Uniquement sur ses formations** | Non (403) |
| Consulter les inscriptions | Toutes | **Uniquement de ses formations** | **Uniquement les siennes** |
| Consulter la moyenne d'un étudiant | Oui | Oui | **Uniquement la sienne** |

> **Point sécurité important** : Sur `POST /api/auth/register` (inscription publique), le rôle est **forcé à `etudiant`**. Même si un attaquant envoie `"role": "admin"` dans le JSON, c'est ignoré. Seul un administrateur authentifié peut créer un compte `admin` ou `formateur` via `POST /api/users`.

---

## 4. Règles de Gestion Implémentées (Cahier des charges §8)

Toutes les règles du cahier des charges sont vérifiées côté serveur dans les services (`src/services/`), **en complément** des validateurs `$jsonSchema` et index uniques posés côté MongoDB par l'Étudiant 1 :

1. **Email unique (étudiant, formateur, utilisateur)** : vérification avant insertion/mise à jour (`409 EMAIL_ALREADY_EXISTS`) + capture de l'erreur MongoDB `11000`.
2. **Pas de double inscription** : un étudiant ne peut pas s'inscrire deux fois à la même formation tant que son inscription n'est pas `annulee` (`409 ALREADY_ENROLLED`).
3. **Respect de la capacité maximale (`capaciteMax`)** : comptage des inscriptions actives (`statut !== 'annulee'`) avant chaque inscription (`409 FORMATION_FULL`) et mise à jour du compteur `nbInscrits` sur la formation (`$inc: { nbInscrits: 1 }` à l'inscription, `-1` à l'annulation).
4. **Bornage des notes `[0..20]`** : `validateNote()` rejette toute valeur hors `[0, 20]` ou non numérique (`400 VALIDATION_ERROR`). Impossible également de noter une inscription annulée (`409`).
5. **Confidentialité étudiant** : un étudiant ne peut consulter que ses propres inscriptions, ses notes et sa propre moyenne (`req.user.refId`).
6. **Périmètre formateur** : un formateur ne peut voir et noter que les étudiants inscrits aux formations dont il est responsable (`formation.formateurId === req.user.refId`).
7. **Suppression contrôlée** :
   - Seul l'`admin` peut supprimer un étudiant, un formateur ou une formation.
   - Une formation possédant au moins une inscription active ne peut pas être supprimée (`409 FORMATION_HAS_INSCRIPTIONS`).
   - Un formateur responsable d'au moins une formation ne peut pas être supprimé (`409 FORMATEUR_HAS_FORMATIONS`).

---

## 5. Sécurité de l'Application (Cahier des charges §15)

Voici les 5 axes de sécurité à expliquer devant le jury :

1. **Protection XSS (équivalent `htmlspecialchars()` en PHP)** :
   - Le cahier des charges demande d'expliquer l'équivalent de `htmlspecialchars()`.
   - Dans `src/utils/security.js`, la fonction `escapeHtml()` remplace `&`, `<`, `>`, `"`, `'` et `/` par leurs entités HTML (`&amp;`, `&lt;`, `&gt;`, `&quot;`, `&#39;`, `&#x2F;`).
   - Elle est appelée automatiquement par `sanitizeString()` lors de la validation de tous les champs texte (`nom`, `prenom`, `titre`, `description`, etc.).
2. **Protection contre les injections NoSQL** :
   - En MongoDB, si un attaquant envoie `{"email": {"$ne": null}, "password": {"$gt": ""}}`, une requête naïve pourrait contourner l'authentification.
   - Le middleware global `sanitizeRequest` (`src/middlewares/sanitize.middleware.js`) parcourt récursivement `req.body`, `req.query` et `req.params` et supprime toute clé commençant par `$` ou contenant `.`.
   - De plus, tous les identifiants passent par `toObjectId()` qui vérifie le format exact sur 24 caractères hexadécimaux (`/^[a-fA-F0-9]{24}$/`).
3. **Validation stricte des entrées (`src/utils/validators.js`)** :
   - Vérification des types, longueurs min/max, formats d'email, complexité des mots de passe (min 8 caractères, au moins 1 lettre et 1 chiffre), dates (`dateFin > dateDebut`) et énumérations (`statut`, `niveau`, `role`).
4. **Protection HTTP & Anti brute-force** :
   - `helmet` configure les en-têtes de sécurité (XSS, clickjacking `X-Frame-Options`, `X-Content-Type-Options`).
   - `cors` restreint l'origine autorisée (`CORS_ORIGIN`) tout en permettant les cookies (`credentials: true`).
   - `express-rate-limit` limite à **20 tentatives / 15 min** sur `/api/auth/login` et `/api/auth/register` (contre le brute-force), et **300 req / 15 min** sur l'API globale.
   - Taille maximale du JSON limitée à `100kb` (contre le déni de service).
5. **Gestion sécurisée des erreurs** :
   - En production (`NODE_ENV=production`), aucune stack trace ni détail technique interne n'est renvoyé au client.

---

## 6. Le travail de l'Étudiant 1 (Dibi) et comment nos deux parties s'assemblent

### A. Comment Dibi a conçu et réalisé la partie Base de données (`db/`)

Tout son travail est écrit en **scripts `mongosh`** dans le dossier `db/` sur la base `ecole_formation` :

1. **Modélisation et choix Références vs Imbrication (`01_schema_indexes.js`)** :
   - **5 collections principales** : `utilisateurs`, `etudiants`, `formateurs`, `formations`, `inscriptions`.
   - **Références par `ObjectId`** entre collections :
     - `utilisateurs.refId` → `_id` de `etudiants` ou `formateurs` (séparation entre authentification et données métier).
     - `formations.formateurId` → `_id` de `formateurs` (relation 1-N).
     - `inscriptions.etudiantId` et `inscriptions.formationId` → table de liaison N-N entre étudiants et formations (avec `statut` et `note`).
   - **Documents imbriqués / tableaux** uniquement pour les données qui appartiennent exclusivement à l'entité : `etudiants.contact` (`telephone`, `ville`) et `formations.tags` (`array` de chaînes).
   - **Validation côté base (`$jsonSchema`)** : MongoDB refuse directement tout document invalide (ex: `note` hors `[0..20]`, `niveau` hors `L1..M2`, `email` malformé, `motDePasse` < 20 caractères).

2. **Index et performances (`01_schema_indexes.js` & `05_index_performance.js`)** :
   - **Index uniques** : `uniq_user_email`, `uniq_etudiant_email`, `uniq_formateur_email`, et l'index composé unique `uniq_inscription_etudiant_formation` (`{ etudiantId: 1, formationId: 1 }`) qui bloque physiquement toute double inscription.
   - **Index composés et spécialisés** : `idx_etudiant_niveau_nom` (`{ niveau: 1, nom: 1 }`), `idx_formation_categorie_prix` (`{ categorie: 1, prix: 1 }`), `idx_formation_statut_date`, `idx_inscription_formation_statut`, un index **texte** français (`txt_formation` sur `titre` et `description`) et un index **partiel** sur `note` (`idx_inscription_note`).
   - **Preuve par `explain("executionStats")`** (`05_index_performance.js`) : compare `COLLSCAN` (balayage complet via `hint({ $natural: 1 })`) vs `IXSCAN` (utilisation d'index) sur les vraies collections puis sur un benchmark de **100 000 documents** pour rendre le gain de temps mesurable.

3. **Peuplement automatique & reproductible (`02_seed.js` + `06_verification.js`)** :
   - Génère **100 étudiants**, **20 formateurs**, **30 formations**, **250 inscriptions** et **121 comptes utilisateurs** avec mots de passe hachés en **bcrypt (`$2b$`, coût 10)**.
   - `06_verification.js` contrôle automatiquement les volumes minimum, l'intégrité référentielle, les règles métier (`nbInscrits` cohérent, aucune note sur inscription annulée) et la présence des index.

4. **Logique CRUD & Pipelines d'agrégation (`03_crud_services.js` & `04_aggregations.js`)** :
   - `03_crud_services.js` montre les opérations MongoDB (`find`, `findOne`, `insertOne`, `updateOne`, `updateMany`, `deleteOne`, `deleteMany`) et les opérateurs (`$gt`, `$gte`, `$lt`, `$lte`, `$in`, `$and`, `$or`, regex).
   - `04_aggregations.js` fournit les pipelines (`$match`, `$group`, `$project`, `$sort`, `$limit`, `$lookup`, `$unwind`) pour les statistiques du tableau de bord (`tableauDeBord()` : totaux, inscriptions par formation, formations par catégorie, prix moyen, note moyenne générale, top 5 formations, top 5 étudiants, taux de remplissage).

---

### B. Comment mon Backend (Étudiant 2) se connecte à sa Base (Étudiant 1)

| Couche | Rôle de Dibi (Étudiant 1) | Mon rôle (Étudiant 2) |
| :--- | :--- | :--- |
| **Données & Schéma** | Définit les 5 collections et les règles `$jsonSchema` dans MongoDB | Lit/écrit exactement les mêmes champs (`motDePasse`, `refId`, `dureeHeures`, `nbInscrits`, statuts) |
| **Sécurité** | Stocke les mots de passe en `bcrypt` (`$2b$`) | Vérifie le mot de passe, génère le **JWT** + cookie `httpOnly`, bloque les injections NoSQL (`$`/`.`) et XSS (`escapeHtml`) |
| **Règles de gestion** | Pose les garde-fous en base (index uniques, `$jsonSchema`) | Applique les règles dynamiques et les droits **RBAC** (`admin`, `formateur`, `etudiant`), vérifie `capaciteMax` et met à jour `nbInscrits` |
| **API HTTP** | Scripts `mongosh` exécutables en local | Expose les routes REST `/api/*` sécurisées que l'interface d'Étudiant 3 appellera |

### Vérifications effectuées ensemble :
1. **Scripts MongoDB (`db/run_all.sh`)** : création des 5 collections, validateurs `$jsonSchema`, index et peuplement → `06_verification.js` : **TOUT EST CONFORME**.
2. **Tests unitaires & intégration (`npm test`)** : **9/9 tests passés** (XSS, NoSQL injection, JWT/RBAC, règles de gestion).
3. **Test réel Express ↔ MongoDB (`ecole_formation`)** : connexion réussie avec les comptes de démo générés par Dibi (`admin@ecole.fr`, `lucas.bernard.f1@ecole.fr`, `sarah.guerin.e1@etu.ecole.fr`), lecture des 100 étudiants, 30 formations, 16 inscriptions du formateur, et inscription d'un nouvel étudiant validée par le `$jsonSchema` réel de MongoDB.

---

## 7. Questions probables du jury en soutenance (et réponses courtes)

- **Pourquoi avoir utilisé le driver natif `mongodb` au lieu de Mongoose ?**
  Pour garder la maîtrise directe des requêtes, des opérateurs MongoDB (`$inc`, `$ne`, `$in`), des projections et de la compatibilité exacte avec les validateurs `$jsonSchema` définis au niveau de la base par l'Étudiant 1.
- **Comment fonctionne l'équivalent de `htmlspecialchars()` en JavaScript ?**
  Dans `src/utils/security.js`, `escapeHtml()` convertit les caractères HTML dangereux (`<`, `>`, `&`, `"`, `'`, `/`) en entités HTML avant enregistrement.
- **Comment empêchez-vous une injection NoSQL sur le login ?**
  Le middleware `sanitizeRequest` supprime récursivement toute clé commençant par `$` ou contenant `.` dans `req.body`, `req.query` et `req.params`, et `validateEmail` exige une chaîne de caractères valide.
- **Que se passe-t-il si deux étudiants s'inscrivent en même temps sur la dernière place ?**
  Le service vérifie `activeCount >= capaciteMax`, puis l'index unique composé `(etudiantId, formationId)` côté MongoDB empêche tout doublon.
- **Comment un étudiant est-il empêché de voir les notes d'un autre étudiant ?**
  Le middleware `authenticate` identifie l'utilisateur via le JWT signé, et le service vérifie `req.user.role === 'etudiant'` pour filtrer strictement sur `req.user.refId` (ou renvoyer `403 FORBIDDEN`).

---

## 8. Le travail de l'Étudiant 3 (`frontend/`) et l'architecture complète à 3

### A. Comment l'Étudiant 3 a conçu le Frontend (`frontend/`)
L'interface est une application **React + Vite** (`frontend/`) structurée autour des 3 rôles du cahier des charges :
- **Connexion & Protection des routes** : `Login.jsx`, `AuthContext.jsx` et `ProtectedRoute.jsx` gèrent le jeton JWT et redirigent l'utilisateur selon son rôle (`admin`, `formateur`, `etudiant`).
- **Tableaux de bord & Graphiques** : `AdminDashboard.jsx` (5 graphiques : inscriptions par formation, formations par catégorie, top 5 formations, top 5 étudiants, étudiants par niveau + cartes de totaux, prix moyen et note moyenne), `FormateurDashboard.jsx` et `EtudiantDashboard.jsx`.
- **Pages métier complètes** :
  - **Admin** : gestion des étudiants, formateurs, formations, inscriptions et comptes utilisateurs (`/api/users`).
  - **Formateur** : consultation de ses formations (`MesFormations.jsx`) et saisie des notes `[0..20]` (`FormationDetail.jsx`).
  - **Étudiant** : catalogue avec recherche/filtres/tri, inscription en un clic, annulation (`MesInscriptions.jsx`), relevé de notes et moyenne (`MesNotes.jsx`).
- **Proxy Vite & Adaptateur (`vite.config.js` + `src/api/backend/server.js`)** :
  - En développement (`npm run dev`), Vite tourne sur le port `5173` et redirige automatiquement toutes les requêtes `/api/...` vers le backend Express sur `http://localhost:3000` (aucun problème de CORS).
  - `src/api/backend/server.js` s'adapte au format `{ success, data }` de notre backend, décode l'échappement HTML (`&amp;` → `&`), synchronise les comptes `/api/users` lors de la création/suppression d'étudiants ou formateurs, et met en cache les données pour respecter le rate-limit (300 req / 15 min).

### B. Vue d'ensemble des 3 parties en soutenance

```text
[Étudiant 3 : Frontend React + Vite (port 5173)]
        │  Appels HTTP /api/... (JWT en Header Bearer)
        ▼
[Étudiant 2 : Backend Node.js / Express (port 3000)]
        │  Authentification, RBAC, Validation, Anti-XSS/NoSQL, Règles de gestion
        ▼
[Étudiant 1 : Base MongoDB `ecole_formation` (port 27017)]
           5 collections, $jsonSchema, index uniques/composés, 250 inscriptions
```
