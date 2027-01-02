# **SUJET**: 

Bonjour, Comme évoqué, lors de notre dernière séance, voici le sujet de votre travail personnel: Un constructeur aéronautique veut mettre à jour son système de pilotage des lignes de production de ses usines. Ils possèdent cinq sites de production : 
- Strasbourg, 
- Le Bourget-du-lac, 
- Toulouse, 
- Cazeaux, 
- Valenciennes. 

Son centre de développement est à Paris ainsi que son DataCenter Le nouveau logiciel devra prendre en compte: 
- la modularité des chaines de production, 
- reprendre la capacité de pilotage des anciennes ainsi que celles de nouvelles productions. 

**Contraintes:** 
- Les lignes de productions ne peuvent être arrêtées plus de 08h00 d’affilé; 
- Les données de production des 50 dernières années doivent être accessibles depuis la nouvelle application; 
- Le métier demande que la fonctionnalité **SSO** soit déployée; 
- Certaines fonctionnalités nécessitent que le serveur s’appelle sur des ports d’écoute spécifique; 
- La gestion des pièces est assurée par l’**ERP** de l’entreprise. 

Il peut y avoir cinquante utilisateurs concomitamment sur le système Prérequis techniques minimum : 
- Interface **GUI** 
- Minimisation du nombre de cliques utilisateur Utilisation de l’**API** de l’**ERP** 

Quelle stratégie mettrez-vous en oeuvre?

---

# **REPONSES**

**Stratégie d’urbanisation et de modernisation du système de pilotage de production**

> **Contexte :** Constructeur aéronautique multi-sites (5 usines : Strasbourg, Le Bourget-du-Lac, Toulouse, Cazeaux, Valenciennes ; Centre de développement et DataCenter central à Paris).  
> **Objectif :** Mettre à jour le système de pilotage des lignes de production (type **MES** – *Manufacturing Execution System*) de manière modulaire, en conservant le pilotage des anciennes lignes tout en intégrant les nouvelles, dans le respect strict des contraintes opérationnelles, techniques et de cybersécurité.

---

## 1. Vision et diagnostic stratégique

### 1.1 Objectif métier & enjeux
* **Vision / Ambition :** Disposer d’un SI industriel unifié, modulaire, sécurisé et pérenne permettant de piloter efficacement l’ensemble des 5 sites de production depuis une architecture rationalisée.
* **Alignement stratégique :** Passer d’un système hérité potentiellement rigide à un SI créateur de valeur (automatisation des tâches à faible valeur ajoutée, continuité opérationnelle, réduction des coûts de maintenance).

### 1.2 Diagnostic synthétique (SWOT du SI industriel)

| | Positif | Négatif |
| :--- | :--- | :--- |
| **Interne** | **Forces (Strengths)**<br>• DataCenter et centre de développement centralisés à Paris (maîtrise, souveraineté des données).<br>• ERP déjà en place pour la gestion des pièces.<br>• Volonté de rationalisation et de modularité. | **Faiblesses (Weaknesses)**<br>• Coexistence d’anciennes et de nouvelles lignes de production (hétérogénéité).<br>• 50 ans d’historique de données à reprendre et rendre accessible.<br>• Contrainte forte d’indisponibilité maximale (≤ 8h d’arrêt continu). |
| **Externe** | **Opportunités (Opportunities)**<br>• Standardisation des flux entre les 5 usines.<br>• Modernisation UX (GUI, SSO, moins de clics) pour gagner en productivité.<br>• Architecture orientée services / API prête pour les futures évolutions. | **Menaces (Threats)**<br>• Cyberattaques industrielles (sabotage, ransomware, vol de propriété intellectuelle aéronautique).<br>• Risque de coupure réseau entre les usines et le DataCenter de Paris.<br>• Non-conformité réglementaire (NIS 2, PPST, RGPD). |

### 1.3 Cadre légal et réglementaire applicable
* **PPST (Protection du Potentiel Scientifique et Technique) :** Secteur aéronautique sensible → hébergement souverain dans le DataCenter interne à Paris (évite l’exposition au **CLOUD Act** / Patriot Act).
* **NIS 2 (Network and Information Security 2) :** Obligation de gestion des risques cybersécurité, de continuité d’activité et de notification d’incidents pour un secteur industriel critique.
* **RGPD :** Applicable aux données des utilisateurs internes (comptes nominatifs, journaux de connexion SSO, traçabilité des actions opérateurs).
* **Security by Design (ANSSI) :** Intégrer la sécurité dès la conception, avant même le découpage fonctionnel détaillé.

---

## 2. Urbanisation du SI cible (Modèle en 4 couches)

### 2.1 Les 4 couches d’urbanisation
1. **Couche Métier :**
   * Processus de pilotage des anciennes et nouvelles chaînes de production.
   * Adaptation modulaire des lignes (ajout/reconfiguration rapide d’une ligne).
   * Consultation de l’historique de production sur 50 ans (traçabilité aéronautique, audits, maintenance).
   * Synchronisation avec la logistique et la gestion des pièces (via l’ERP).
2. **Couche Fonctionnelle (Zones, Quartiers, Îlots) :**
   * **Zone Métier** → **Quartier Production matérielle** :
     * *Îlot 1 :* Pilotage temps réel des lignes (anciennes & nouvelles).
     * *Îlot 2 :* Gestion modulaire des configurations de chaînes.
     * *Îlot 3 :* Consultation et historisation des données (50 ans).
   * **Zone Métier** → **Quartier Gestion des ressources / Pièces** (porté par l’ERP).
   * **Zone Support** → **Quartier Sécurité & Identité** (SSO, gestion des droits, journalisation).
   * *Principe directeur :* **Cohésion forte** à l’intérieur de chaque îlot et **couplage faible** entre eux (interfaces claires et interchangeabilité des modules).
3. **Couche Applicative :**
   * Nouveau logiciel de pilotage (**MES modulaire**) découpé en services/modules (un socle commun + des adaptateurs pour anciennes et nouvelles lignes).
   * **API de l’ERP** pour récupérer/mettre à jour la gestion des pièces (aucune duplication de référentiel).
   * **Fournisseur d’identité SSO** (ex. Active Directory / OIDC / SAML 2.0) pour l’authentification unique des 50 utilisateurs simultanés.
   * **Base de données opérationnelle** + **Base d’archives/historique optimisée** pour les 50 dernières années (indexée et en lecture seule pour préserver les performances du pilotage temps réel).
4. **Couche Technique :**
   * **DataCenter à Paris :** Serveurs applicatifs virtualisés/conteneurisés en haute disponibilité (cluster actif/passif ou actif/actif), bases de données répliquées, stockage capacitif pour 50 ans d’historique.
   * **Réseau multi-sites :** Liens WAN sécurisés et redondés (VPN IPsec / MPLS) reliant les 5 usines (Strasbourg, Le Bourget-du-Lac, Toulouse, Cazeaux, Valenciennes) au DataCenter de Paris.
   * **Postes opérateurs (usines) :** Navigateur web ou client léger accédant à l’interface GUI, redimensionnés pour 50 utilisateurs concomitants.

---

## 3. Cartographies (Applicative, Flux et Infrastructure)

### 3.1 Cartographie applicative et de déploiement

```mermaid
flowchart LR
    subgraph Usines["5 Sites de Production (Strasbourg, Le Bourget-du-Lac, Toulouse, Cazeaux, Valenciennes)"]
        GUI["Postes Opérateurs<br/>Interface GUI (50 utilisateurs simultanés)"]
        Lignes["Chaînes de production<br/>(Anciennes & Nouvelles)"]
    end

    subgraph Paris["DataCenter de Paris (Front / Middle / Back Office)"]
        FW["Pare-feu / Reverse Proxy<br/>(Filtrage strict des ports)"]
        SSO["Service SSO<br/>(OIDC / SAML / AD)"]
        MES["Nouveau Logiciel MES Modulaire<br/>(Modules Pilotage + Adaptateurs)"]
        ERP["ERP Entreprise<br/>(API Gestion des pièces)"]
        DB_PROD[("BDD Production<br/>(Temps réel)")]
        DB_HIST[("BDD Archives<br/>(50 ans d'historique)")]
    end

    GUI -- "HTTPS (443) + SSO" --> FW
    FW --> SSO
    FW --> MES
    Lignes -. "Ports d'écoute spécifiques<br/>(flux OT isolés & filtrés)" .-> FW
    MES -- "API REST/HTTPS (443)" --> ERP
    MES --> DB_PROD
    MES -- "Lecture seule / Indexée" --> DB_HIST
```

### 3.2 Cartographie des flux (matrice simplifiée)

| Source | Destination | Protocole / Port d’écoute | Usage | Sécurité |
| :--- | :--- | :--- | :--- | :--- |
| Postes GUI (5 usines) | Reverse Proxy / MES (Paris) | HTTPS / `443` | Interface utilisateur (GUI) | TLS + VPN + SSO |
| MES | Serveur SSO | HTTPS / `443` (ou LDAPS `636`) | Authentification unique | TLS + certificats |
| MES | API ERP | HTTPS / `443` | Gestion des pièces (couplage faible) | Token API / mTLS |
| Serveur MES / Fonctionnalités spécifiques | Modules internes / Équipements | **Ports spécifiques documentés** (liste blanche) | Appels serveur-à-serveur / pilotage | Filtrage pare-feu strict (source/destination) |
| MES | BDD Production & BDD 50 ans | Port BDD interne (ex. `5432` / `3306`) | Données actives & historiques | Flux limité au sous-réseau Back Office |

### 3.3 Réponse aux prérequis techniques et ergonomiques
* **Interface GUI & minimisation des clics :**
  * Co-conception UX avec les opérateurs terrain avant développement (maquettes testées).
  * Tableau de bord synthétique unique (état des lignes, alertes, pièces associées via l’API ERP) avec actions rapides en **1 à 2 clics maximum**.
  * Authentification transparente grâce au **SSO** (suppression des ressaisies de mots de passe).
  * Recherche rapide et filtrage efficace sur l’historique des 50 ans.
* **Intégration de l’API de l’ERP :**
  * Utilisation d’une couche d’adaptation (*Anti-Corruption Layer*) pour isoler le MES des évolutions futures de l’ERP.
  * Mise en cache contrôlée / file d’attente asynchrone pour gérer un éventuel ralentissement temporaire de l’ERP.
* **Ports d’écoute spécifiques :**
  * Recensement exhaustif dans la cartographie des flux (source, destination, port, protocole).
  * Ouverture stricte en liste blanche uniquement dans les zones réseau nécessaires (**principe du moindre privilège**).

---

## 4. Stratégie de cybersécurité et analyse des risques (ISO 27005 / EBIOS RM)

### 4.1 Besoins de sécurité (Critères DIC)
* **Disponibilité :** **Critique (< 4h à 8h max).** Les lignes ne pouvant pas s’arrêter plus de 08h00 d’affilée, l’objectif de reprise (RTO) doit être inférieur à **4h** afin de garder une marge de sécurité opérationnelle.
* **Intégrité :** **Intègre.** Toute altération des ordres de pilotage ou des données historiques aéronautiques est inacceptable.
* **Confidentialité :** **Réservé / Privé.** Accès nominatif via SSO, droits au plus juste (RBAC), protection des données industrielles sensibles (PPST).
* **Traçabilité / Preuve :** Journalisation centralisée des actions utilisateurs et des appels système (utile en cas d’audit ou d’incident).

### 4.2 Défense en profondeur & ségrégation réseau
* Découpage du DataCenter et du réseau en zones cloisonnées :
  * **Front Office / DMZ interne :** Reverse proxy, terminaison TLS, contrôle d’accès.
  * **Middle Office :** Serveurs applicatifs MES et services d’intégration (API ERP, SSO).
  * **Back Office :** Bases de données de production et archives 50 ans (non exposées directement aux postes clients).
  * **Zone Industrielle (OT) des 5 usines :** Séparée du réseau bureautique (IT) avec des pare-feu industriels autorisant uniquement les flux nécessaires (y compris les ports spécifiques).

### 4.3 Principaux risques identifiés et traitement (Option : Réduction du risque)

| Risque | Gravité | Vraisemblance | Mesures de réduction du risque |
| :--- | :--- | :--- | :--- |
| **Dépassement des 8h d’arrêt de production lors de la migration** | Critique | Significative | Déploiement site par site, bascule sur fenêtre de maintenance, répétition à blanc, **plan de retour arrière (rollback) testé**. |
| **Intrusion / sabotage via les ports d’écoute spécifiques** | Critique | Significative | Filtrage firewall en liste blanche, cloisonnement réseau IT/OT, authentification mutuelle, supervision/détection (SIEM). |
| **Perte ou corruption des 50 ans d’historique** | Importante | Minime à Significative | Migration sans suppression des archives sources, vérifications d’intégrité (hash), sauvegardes régulières externalisées et testées. |
| **Indisponibilité du DataCenter de Paris ou lien WAN** | Critique | Significative | Redondance des liens réseau des 5 usines, PRA/PCA documenté, mode dégradé local temporaire si possible. |
| **Indisponibilité de l’API de l’ERP** | Importante | Significative | Gestion des erreurs / retries, alertes d’exploitation, cache temporaire en lecture pour les pièces critiques. |

---

## 5. Stratégie de conduite de projet et de déploiement

Pour garantir **zéro arrêt > 8h00** et sécuriser la coexistence des anciennes et nouvelles lignes, la stratégie retenue est un **déploiement progressif par site (approche pilote puis vague par vague)** avec migration préalable des données historiques.

### 5.1 Les 12 actions obligatoires du projet (selon la méthodologie du cours)
1. **Revue des prérequis du projet :** Audit de l’existant sur les 5 usines, inventaire des anciennes/nouvelles lignes, recensement exact des ports d’écoute spécifiques, documentation de l’API ERP et évaluation du volume des 50 ans de données.
2. **Définition de la stratégie du projet :** Choix d’un déploiement **site par site** en commençant par un site pilote représentatif (ex. **Cazeaux** ou **Le Bourget-du-Lac**) avant de déployer **Strasbourg, Valenciennes**, puis le site le plus critique (**Toulouse**).
3. **Construction / adaptation de l’infrastructure support :** Préparation des serveurs/VMs/conteneurs au DataCenter de Paris, dimensionnement réseau pour 50 utilisateurs simultanés, stockage capacitif pour 50 ans et raccordement au SSO.
4. **Migration logicielle et des données :** Développement modulaire (Paris), création des scripts ETL pour charger les **50 ans d’historique** *en amont* et en tâche de fond (sans arrêter les usines), avec un delta final très court le jour J.
5. **Recette préparatoire :** Tests fonctionnels (anciennes + nouvelles lignes), tests d’intégration API ERP, tests de charge (50 utilisateurs concomitants), tests UX (nombre de clics) et tests de sécurité/pare-feu sur les ports spécifiques.
6. **Préparation de l’environnement définitif :** Mise en place des règles firewall finales, certificats TLS, comptes/rôles SSO, supervision et formation des opérateurs du site pilote.
7. **Stratégie de mise en production (MEP) :** Planification d’une fenêtre d’arrêt maîtrisée **inférieure à 8h00** (ex. week-end ou arrêt programmé : 2h bascule + 2h tests + 4h de marge de sécurité / rollback).
8. **Mise en production :** Bascule du site pilote (synchronisation du delta des données, activation du nouveau MES, maintien de l’ancien en veille chaude).
9. **VABFO (Vérification d’Aptitude au Bon Fonctionnement Opérationnel) :** Tests métiers réels sur la ligne (pilotage, appel API ERP, consultation archives 50 ans, connexion SSO, ports spécifiques).
10. **Ouverture de service :** Autorisation officielle de reprise de la production par le site.
11. **VSR (Vérification de Service Régulier) :** Période d’observation renforcée (ex. 2 à 4 semaines) pour valider la stabilité, les performances et les temps de réponse avant de passer au site suivant.
12. **Stratégie de retour arrière (Rollback) :** Procédure chronométrée permettant de revenir à l’ancien système en moins d’1h si un blocage critique survient pendant la VABFO (garantissant de ne jamais dépasser les 8h d’arrêt).

### 5.2 Gouvernance : Matrice RACI simplifiée
*Légende : **R** = Responsable (exécute), **A** = Acteur/Approbateur (rend compte), **C** = Consulté, **I** = Informé.*

| Action | Direction | Métier / Usines | CDP | Dev (Paris) | Admin DC / Réseau | RSSI |
| :--- | :---: | :---: | :---: | :---: | :---: | :---: |
| 1. Revue des prérequis | I | C | A | R | R | C |
| 2. Stratégie du projet | A | C | R | C | C | C |
| 3. Infrastructure support (DC Paris) | I | I | A | C | R | C |
| 4. Migration logicielle & 50 ans données | I | C | A | R | R | I |
| 5. Recette préparatoire | I | R | A | R | C | C |
| 6. Préparation environnement définitif | I | I | A | C | R | R |
| 7. Stratégie de MEP & Rollback | A | C | R | C | R | C |
| 8. Mise en production | I | C | A | R | R | I |
| 9. VABFO | I | R | A | C | C | I |
| 10. Ouverture de service | A | R | R | I | I | I |
| 11. VSR | I | C | A | R | R | C |
| 12. Retour arrière (si incident) | I | C | A | R | R | I |

### 5.3 Logique de rétroplanning
Partir des fenêtres d’arrêt planifiées des 5 usines (**T0 de chaque site**) et remonter dans le temps pour caler :
* **T0 − 1 semaine :** Gel des évolutions, tests de charge/sécurité finaux et répétition à blanc du rollback.
* **T0 − 1 mois :** Formation des opérateurs, chargement initial des 50 ans de données en environnement de recette/préprod.
* **T0 − 3 mois :** Livraison du socle modulaire + adaptateurs + validation de la maquette GUI (nombre de clics).
* **Lancement du projet :** Validation de l’urbanisation, du contrat d’API ERP, de la matrice des flux (ports) et du cahier des charges sécurité.

---

## 6. Conclusion

La stratégie proposée repose sur **l’urbanisation en 4 couches**, **la modularité** (permettant de piloter anciennes et nouvelles lignes sans tout réécrire), **le couplage faible avec l’ERP** (via son API), **la séparation entre données temps réel et historique de 50 ans**, et une **cybersécurité intégrée dès la conception** (SSO, défense en profondeur, contrôle strict des ports spécifiques).  
Enfin, le **déploiement progressif site par site** adossé à une **migration préalable des données**, une **VABFO/VSR** et un **plan de retour arrière testé** garantit le respect impératif de la contrainte d’arrêt maximal de **08h00** sur les chaînes de production.

