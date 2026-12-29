# Guide du devoir — Management des Services IT (Modules 1 à 5)

**Cours :** Management des Services IT (Master 1 & 2 IRIS — Mame Coumba NDAO)  
**Cas fil rouge :** Maison Lumière — Bureau de gestion des services informatiques (ITSM)  
**Domaine de notre équipe :** **Client** (`Salesforce Service Cloud (SFSC)`, `Mastermind`, `Salesforce Marketing Cloud (SFMC)`)  
**Échéance :** 20 décembre 2026 à 23h59 (remise sur Teams)  
**Format attendu :** 1 seul document par équipe, **12 pages maximum** (hors page de garde), **1 à 3 pages par pièce**, rédigé en français.

---

## 1. De quoi parle le devoir ? (Le contexte en bref)

### L'entreprise : Maison Lumière
Maison Lumière est une maison de luxe française :
- **850 M€** de chiffre d'affaires annuel ;
- **180 boutiques** dans **42 pays** (France = 1er marché, Italie = 2e marché) ;
- Activité **e-commerce** ≈ **1/3 des ventes** (en forte croissance) ;
- **~1 200 clients VIP** qui concentrent une part majeure du chiffre d'affaires ;
- **Événement critique — La Semaine Dorée** : démarre le dernier vendredi de novembre pendant 7 jours (trafic site **×4**, **12 % du CA annuel** ≈ 100 M€, 1 heure de panne paiement = **180 000 €** de perte directe) ;
- **Nouvel entrepôt à Milan** : ouvre début décembre, les flux de commande doivent être raccordés avant l'ouverture.

### Le problème à résoudre
Il y a 18 mois, un nouvel écosystème de **10 applications** (orchestrées par **MuleSoft**) a été mis en production. Le projet (*Build*) a été un succès, puis l'équipe projet s'est dissoute sans organiser la gestion quotidienne (*Run*). Résultat : les pannes se répètent, les boutiques s'agacent, 40 % des tickets P3 sont mal qualifiés, seuls 41 flux sur ~120 sont documentés, et il n'y a aucun outil ITSM unique.

### Votre rôle : le Bureau ITSM (Domaine Client)
La Directrice des Systèmes d'Information (**Claire Danvers**) vous donne 8 semaines avant la Semaine Dorée pour reprendre le contrôle du *Run*. La promotion est divisée en **6 équipes** (Commerce, Transactions, Logistique, **Client**, Finance, Intégration).

**Notre équipe gère uniquement le domaine Client**, qui regroupe 3 applications :
1. **Salesforce Service Cloud (SFSC)** : outil du service client (gestion de la relation client / CRM).
2. **Mastermind** : outil de *clienteling* utilisé en boutique par les vendeurs (180 boutiques).
3. **Salesforce Marketing Cloud (SFMC)** : campagnes et marketing relationnel.

**Flux d'intégration MuleSoft qui touchent directement notre domaine :**
- `Stock-to-Mastermind` : du WMS: Warehouse Management System (Système de gestion d'entrepôt) Logimoda vers Mastermind, en temps réel (~25 000 mouvements/jour, latence nominale 1 s, **non documenté**).
- `Sales-sync-weekend` : entre Mastermind et SFSC, batch le lundi à 8 h (~48 000 enregistrements, dure ~2 h, **non documenté**).
- Flux liés à SFMC : compris dans les « environ 115 autres flux » non détaillés.

---

## 2. Qu'est-ce que tous ces fichiers dans le dossier ?

| Fichier | Ce que c'est | À quoi il sert pour le devoir |
|---|---|---|
| `Devoir_Dossier_de_service_modules_1_a_5.pdf` | **La consigne officielle du devoir** | Liste exactement les 4 pièces attendues (M1, M2-M3, M4, M5), le journal de décisions, les règles de rédaction et un exemple de réponse attendue. |
| `Cas_Pratique/Cas_Fil_Rouge_Maison_Lumiere_Dossier_Etudiants.pdf` | **Le dossier de présentation du cas** | Donne tous les chiffres de Maison Lumière, les 10 applications, les 6 équipes, les interlocuteurs, les indicateurs actuels (MTTR, SLA, FCR…) et les contraintes (budget 350 k€, pas de recrutement avant janvier, Service Desk 7h-20h lun-sam). |
| `Cas_Pratique/Cas_Fil_Rouge_Maison_Lumiere_Annexe_Technique.pdf` | **L'annexe technique (T1 à T6)** | Contient les pièces techniques brutes : schéma d'architecture (`T1`), extraits de logs MuleSoft (`T2`), courbe de temps de réponse Mastermind le lundi (`T3`), règles d'alerting (`T4`), fiche N1 à compléter (`T5`), brouillon de RFC (`T6`). *Note : la Partie 2 (pages 8-10) contient les éléments de corrigé de l'intervenante.* |
| `Cas_Pratique/Pièce 2 – Chaîne de valeur de la commande de Milan – Domaine Client - Google Docs.pdf` | **Le brouillon de Marietou Diallo pour M2-M3** | Travail déjà commencé par une membre de l'équipe sur la pièce des modules 2 et 3 (avec un scénario d'hypothèses H1 à H6 en attendant la vraie Pièce 2). |
| `Support_de_cours/Management_des_Services_IT_ITSM_Cours.pdf` | **Le support de cours complet (M1 à M20)** | Contient les définitions ITIL 4, les cas pratiques et les corrigés types pour chaque module (M1 = service IT, M2-M3 = ITIL 4 & SVS, M4 = incidents, M5 = problèmes). |
| `note` | **Tes notes de cours (M1)** | Résumé personnel du module 1 (Build vs Run, Projet vs Service, mini cas pratique d'identification de 8 services IT). |
| `img devoir.png` | **Capture de la consigne Teams** | Précise les documents à utiliser par module et l'échéance (20 décembre 2026). |
| `img1.png`, `img2.png`, `img3.png` | **Captures du post de lancement du cas** | Expliquent le contexte initial, ce qui était demandé dès le Module 1 et le tableau des 6 domaines. |

### ⚠️ Point d'attention : pièces de l'énoncé manquantes dans le dossier
Dans `img devoir.png`, l'intervenante mentionne 4 pièces de données complémentaires distribuées en cours/Teams :
- **Pièce 1** : le message du directeur Retail (pour M1) ;
- **Pièce 2** : le parcours détaillé d'une commande vers Milan (pour M2-M3) ;
- **Pièce 3** : les douze tickets d'une journée type (pour M4) ;
- **Pièce 4** : le journal des incidents depuis mai (pour M5).

Ces 4 pièces ne sont pas encore dans ce dossier. Si tu peux les récupérer sur Teams, elles nous donneront les chiffres exacts. **Sinon, la règle officielle du cas (section 7 du dossier étudiants) est claire :** *ne pas cacher les données manquantes, les signaler explicitement, poser une hypothèse assumée et l'inscrire dans le journal de décisions* (comme l'a déjà fait Marietou dans son brouillon).

---

## 3. Ce qu'elle demande de faire (pièce par pièce)

Le dossier complet rassemble **4 pièces** (1 à 3 pages chacune) + **1 journal de décisions**, pour un total de **12 pages maximum** (hors page de garde).

### Pièce 1 — Module 1 : Fiche par service
Pour **chaque service du domaine Client** (issus de `SFSC`, `Mastermind`, `SFMC` — attention : un service est ce que les utilisateurs obtiennent, pas juste le nom du logiciel) :
- **Ce qu'il rend aux utilisateurs** (à quoi il sert et qui l'utilise : vendeurs en boutique, conseillers service client, équipes marketing…).
- **Sa criticité** (`critique`, `importante` ou `standard`) **justifiée par au moins deux chiffres** tirés du dossier (ou hypothèses assumées).
- **Le niveau de service (SLA) proposé** : en **pourcentage** (ex : 99,5 %) **et en minutes de panne tolérée par mois** (sur une base de 43 200 minutes/mois).
- **Le délai de rétablissement** d'un incident de gravité **P0** (en heures/minutes).

### Pièce 2 — Modules 2 et 3 : Schéma et analyse (Chaîne de valeur)
*(Déjà bien avancée dans le brouillon de Marietou)*
- **La chaîne de valeur** de la commande de 3 500 € livrée à Milan.
- **Les étapes qui relèvent du domaine Client** (ex : affichage du stock dans Mastermind via `Stock-to-Mastermind`, synchro des ventes/clients le lundi via `Sales-sync-weekend`, suivi service client dans SFSC, communication SFMC).
- **L'écart en heures** entre le délai attendu et le délai constaté (et ce que perd le domaine Client : perte d'information et lenteur).
- **Une action que notre équipe peut mener seule** sans attendre les autres équipes (avec responsable, date et ce qu'on sacrifie).
- **L'analyse des dépendances** (d'après `T1` et `T2`) : montrer que tous les flux partagent le même runtime MuleSoft (2 workers), et préciser ce qu'on demande à l'Intégration et à la Logistique en échange de notre aide.

### Pièce 3 — Module 4 : Grille de gravité et procédure d'incident majeur
1. **La grille de gravité de P0 à P4** adaptée au domaine Client, avec un **exemple concret par niveau** (et les délais de prise en charge / résolution cohérents avec M1).
2. **La procédure d'incident majeur (P0/P1)** :
   - Qui tient quel rôle (Incident Commander, communicant, investigateurs, escalade…) ;
   - Ce qui se passe précisément à **5 minutes**, **15 minutes** et **30 minutes**.
3. **La qualification des tickets de la journée** (Pièce 3) qui concernent le domaine Client, **justifiée en une phrase chacun** (ex : est-ce un incident P0-P4 ou une demande de service mal qualifiée ?).

### Pièce 4 — Module 5 : Registre des problèmes
1. **Pour chaque incident du journal (Pièce 4) qui concerne le domaine Client** : décider s'il faut **ouvrir un problème (PRB) ou non**, et expliquer pourquoi (rappel du cours : un incident qui se répète ou dont la cause est inconnue devient un problème).
2. **Pour au moins un problème ouvert** : mener une analyse en **5 Pourquoi (5 Whys)** qui aboutit à une **cause racine** (souvent technique + organisationnelle) et à une **décision** (correctif définitif).
   - *Dans l'annexe technique (`T2`, `T3`, `T5`), le cas central du domaine Client est la lenteur des fiches clients Mastermind chaque lundi matin entre 9 h et 10 h 15 à cause du batch `Sales-sync-weekend` lancé à 8 h sans propriétaire.*
3. **Compléter la fiche N1 (`T5`)** (erreur connue / *runbook* utilisable par un technicien niveau 1 sans connaître MuleSoft).

### Le Journal de décisions (transverse, obligatoire)
Un tableau à **5 colonnes** qui accompagne tout le dossier :
1. **Date**
2. **Décision**
3. **Justification chiffrée**
4. **Personne de l'équipe qui en répond** (responsable)
5. **Ce que la décision sacrifie**

Règles du journal :
- **Au moins 6 décisions** prises par l'équipe depuis le Module 1.
- Si une décision est **révisée** en cours de route (ex : criticité réévaluée, hypothèses remplacées), elle apparaît **deux fois**, avec la raison du changement.

---

## 4. Les règles de rédaction à respecter impérativement

1. **Chaque chiffre cite sa source** : une pièce du dossier (`dossier étudiants`, `T1`, `T2`, `pièce 3`…) ou une **hypothèse assumée** écrite explicitement comme telle.
2. **Chaque action a un responsable et une date** (sinon, « c'est une intention »).
3. **Chaque arbitrage dit ce qu'il sacrifie** (« choisir, c'est renoncer à quelque chose »).
4. **En français et sigles développés** à la première occurrence, ex : `accord de niveau de service (SLA)`.
5. **Cohérence d'une pièce à l'autre** : un SLA annoncé en M1 doit se retrouver dans la grille P0-P4 de M4 et dans le registre de M5 (ou son changement doit être expliqué dans le journal).
6. **Pas d'équipe isolée** : quand notre domaine dépend d'une autre équipe (Intégration, Logistique, Service Desk…), il faut le dire et indiquer ce qu'on lui demande **en échange**.

---

## 5. Comment nous allons traiter le devoir étape par étape

1. **Vérifier les pièces manquantes** : voir si tu peux récupérer les Pièces 1, 3 et 4 (et la vraie Pièce 2) sur Teams ; sinon, on posera des hypothèses propres et traçables.
2. **Rédiger M1** : définir les services du domaine Client (`SFSC`, `Mastermind`, `SFMC`), leur criticité chiffrée et leurs SLA.
3. **Finaliser M2-M3** : relire et compléter le brouillon de Marietou (notamment la date de l'action et l'articulation avec le reste du dossier).
4. **Rédiger M4** : construire la grille P0-P4 Client, la timeline d'incident majeur (5 / 15 / 30 min) et qualifier les tickets.
5. **Rédiger M5** : bâtir le registre des problèmes, l'analyse en 5 Pourquoi sur les lenteurs Mastermind du lundi (`T2`/`T3`) et compléter la fiche N1 (`T5`).
6. **Consolider le Journal de décisions** (≥ 6 entrées) et mettre en forme le dossier final (≤ 12 pages).
