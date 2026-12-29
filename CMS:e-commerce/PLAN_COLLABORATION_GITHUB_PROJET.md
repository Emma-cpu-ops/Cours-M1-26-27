# 🚀 Projet Boutique E-Commerce (CMS & WooCommerce)
## Plan d'Organisation Git, Répartition d'Équipe & Planning de Travail (3 Personnes)

> **Module :** B3.2 CMS, E-Commerce & Mobile (M1 Info Dev)  
> **Échéance de rendu :** Lundi 7 décembre 2026 (avant le cours)  
> **Soutenance :** 5 minutes par groupe le 7 décembre 2026  
> **Barème clé :** *« Des commits réguliers, de plusieurs membres du groupe, avec des messages lisibles. Aucun secret dans le dépôt. »*

---

## 🎯 1. Répartition des Rôles (3 Membres)

Pour éviter tout conflit sur Git et garantir que chaque membre ait un historique de commits riche et régulier, chacun prend en charge un domaine bien délimité du dépôt :

| Rôle | Membre assigné | Fichiers et dossiers sous sa responsabilité | Tâches principales |
| :--- | :--- | :--- | :--- |
| **Membre 1 : Identité & Design** | *(Nom / Prénom)* | `charte/`<br>`theme/`<br>`README.md` (section captures) | • Définition de la charte graphique et du logo (SVG/PNG)<br>• Création du thème en blocs (Twenty Twenty-Five)<br>• Personnalisation de l'accueil, en-tête, pied de page et vue mobile (390px)<br>• Export du thème dans `theme/` et prises de captures |
| **Membre 2 : Cadrage Métier & Catalogue** | *(Nom / Prénom)* | `NOTE.md`<br>Catalogue WooCommerce<br>`README.md` (sécurité & sources) | • Rédaction de la note de cadrage `NOTE.md` (CMS vs sur-mesure + schéma Mermaid du modèle de données)<br>• Saisie des 12 produits (images, variations, stocks, promotions, UGS)<br>• Configuration TVA (20% / 5,5%), livraison, code promo et pages légales |
| **Membre 3 : DevOps, Docker & API** | *(Nom / Prénom)* | `docker-compose.yml`<br>`scripts/`<br>`sauvegardes/`<br>`api/`<br>`.env.example` | • Création de l'infrastructure Docker (`wordpress`, `mariadb`, `wordpress:cli`)<br>• Écriture des scripts `scripts/sauvegarde.sh` et `scripts/restauration.sh`<br>• Conception et export de la collection Postman (`api/boutique.postman_collection.json`)<br>• Test de restauration de la boutique dans Docker |

---

## 📅 2. Planning des 4 Semaines (Rétroplanning)

```text
Semaine 1 (10 au 15 nov.) ──► Choix du client, charte graphique, dépôt Git, site Local, NOTE.md débutée
Semaine 2 (16 au 22 nov.) ──► Thème personnalisé, accueil en blocs, catalogue (12 produits complets)
Semaine 3 (23 au 29 nov.) ──► TVA, transporteurs, paiements test, commande de test, collection Postman
Semaine 4 (30 nov. au 6 déc.) ► Sauvegarde/restauration Docker validée, README final, répétition soutenance
7 Décembre 2026           ──► Rendu du lien GitHub sur Teams + Soutenance de 5 minutes
```

---

## 📁 3. L'Arborescence Stricte du Dépôt Git

Le professeur pénalise les dépôts qui contiennent les fichiers d'installation complets de WordPress. On ne versionne **que** ce que nous produisons nous-mêmes :

```text
boutique-client/
├── README.md               # Présentation, captures d'écran, mesures de sécurité, relance
├── NOTE.md                 # Note de cadrage de 2 pages (Partie 1) + schéma Mermaid
├── charte/                 # Logo (fond transparent) et charte graphique du client
├── theme/                  # Thème exporté depuis l'éditeur de site
├── api/                    # Collection Postman (boutique.postman_collection.json)
├── docker-compose.yml      # Configuration Docker (mariadb, wordpress, cli)
├── scripts/
│   ├── sauvegarde.sh       # Script d'export WP-CLI + compression médias
│   └── restauration.sh     # Script d'import SQL + wp search-replace
├── sauvegardes/            # Export SQL et archive des médias de démonstration
├── .env.example            # Gabarit des variables (DB_USER, DB_PASSWORD sans vraies valeurs)
└── .gitignore              # Exclusion des secrets et fichiers lourds
```

### Fichier `.gitignore` obligatoire dès le 1er jour :
```gitignore
# Secrets et mots de passe (CRITIQUE pour la note)
.env
*.key
*.pem

# Ne JAMAIS committer le cœur WordPress ni les dossiers complets de Local
wp-admin/
wp-includes/
wp-content/uploads/
wp-config.php

# Fichiers systèmes parasites
.DS_Store
Thumbs.db
```

---

## 🌿 4. Règle de Travail Git au Quotidien (GitHub Flow)

### Règle absolue :
> ⛔ **Ne jamais faire de `git push` directement sur la branche `main` !**  
> Chaque membre crée sa branche, fait ses commits, et ouvre une Pull Request (PR).

### Guide pratique pour chaque membre :

#### 1. Démarrer une nouvelle tâche (sur sa propre branche)
```bash
# Se placer sur main et récupérer le travail des collègues
git checkout main
git pull origin main

# Créer sa branche de fonctionnalité
git checkout -b feat/nom-de-la-tache
# Exemples : feat/charte-client, feat/note-cadrage, feat/docker-scripts
```

#### 2. Enregistrer son travail avec des commits lisibles
```bash
git add .
git commit -m "feat(theme): mise en place de la palette et de l'en-tête"
git push -u origin feat/nom-de-la-tache
```
*Préfixes recommandés pour les commits :*
* `feat:` (nouvelle fonctionnalité, nouveau fichier)
* `fix:` (correction d'un bug ou d'une erreur)
* `docs:` (modification du README, NOTE.md ou charte)
* `style:` (ajustements CSS / blocs)

#### 3. Fusionner sur `main`
* Allez sur GitHub et cliquez sur **Compare & pull request**.
* Un des deux autres membres relit rapidement et clique sur **Merge pull request**.
* Tout le monde revient sur `main` et met à jour sa machine :
  ```bash
  git checkout main
  git pull origin main
  ```

---

## 🔄 5. Comment se synchroniser sur WordPress entre nous ?

WordPress enregistre tout dans sa base MySQL (pas dans de simples fichiers). Pour que tout le monde ait les mêmes produits et réglages :

1. **Quand un membre ajoute des produits / modifie WooCommerce :**
   * Dans son terminal Local, il lance le script :
     ```bash
     bash scripts/sauvegarde.sh
     ```
   * Il commit les fichiers générés dans `sauvegardes/` et fait une Pull Request.
2. **Quand les autres membres récupèrent la mise à jour :**
   * Ils font `git pull origin main`.
   * Ils lancent le script de restauration :
     ```bash
     bash scripts/restauration.sh
     ```
   * Leur WordPress local est instantanément à jour avec les mêmes produits et images !

---

## ✅ 6. Checklist de Validation Finale (Avant Rendu du 7 Décembre)

- [ ] **Zéro secret dans Git :** La commande suivante ne doit renvoyer absolument aucun résultat :
  ```bash
  git grep -nE "ck_|cs_|password|DB_PASSWORD"
  ```
- [ ] **Historique d'équipe :** Chaque membre du groupe a au moins plusieurs commits à son nom sur GitHub.
- [ ] **6 captures d'écran minimum dans le README :** Accueil, fiche produit, panier, commande, vue mobile (390px), boutique restaurée dans Docker.
- [ ] **Test de restauration réussi :** La restauration Docker a été testée et validée avec succès sur la machine d'un autre membre.
- [ ] **Soutenance calée (5 minutes chrono) :**
  * 1 min : Client & Charte
  * 2 min : Parcours d'achat complet en direct
  * 1 min : Démonstration Docker ou Postman
  * 1 min : Rétrospective & ce qu'on ferait autrement
  * *(Règle : les 3 membres doivent prendre la parole).*
