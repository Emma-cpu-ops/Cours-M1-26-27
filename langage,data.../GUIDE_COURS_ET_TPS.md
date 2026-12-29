# 📘 Guide Ultime Big Data & TP (Hadoop, YARN, Spark, Hive, HBase)
> **Cours de Big Data — Enseignant : Kodjo EDAH**  
> *Environnement 100% Cloud et Gratuit via GitHub Codespaces (0 Mo de RAM consommée sur votre ordinateur)*

---

## 📑 Sommaire
1. [Étape 1 : Accès Cloud Gratuit sur GitHub (Codespaces)](#1-étape-1--accès-cloud-gratuit-sur-github-codespaces)
2. [Étape 2 : À quoi servent les outils & Commandes clés du cours](#2-étape-2--à-quoi-servent-les-outils--commandes-clés-du-cours)
3. [Étape 3 : Guide pas-à-pas pour chaque TP (Du TP 01 au TP 08)](#3-étape-3--guide-pas-à-pas-pour-chaque-tp-du-tp-01-au-tp-08)
4. [Étape 4 : Fiche Spéciale — Rendu Devoir TP 03 (Échéance 9 Décembre)](#4-étape-spéciale--rendu-devoir-tp-03-échéance-9-décembre)
5. [Astuces & FAQ en cas de problème](#5-astuces--faq-en-cas-de-problème)

---

## 1. Étape 1 : Accès Cloud Gratuit sur GitHub (Codespaces)

Pourquoi utiliser GitHub Codespaces ?  
L'image Docker du cours regroupe Hadoop, YARN, Spark, Hive et HBase dans un conteneur qui demande **plus de 6 Go de mémoire RAM**. Pour éviter de faire ramer, surchauffer ou planter votre ordinateur, vous allez tout faire tourner sur les serveurs de GitHub.

### Procédure de démarrage :
1. **Connectez-vous à votre compte GitHub** (créez-en un gratuitement sur [github.com](https://github.com) si ce n'est pas fait).
2. **Allez sur le dépôt du professeur** :  
   👉 [https://github.com/elomedah/big-data](https://github.com/elomedah/big-data)
3. **Forker le dépôt (Recommandé)** :
   * Cliquez sur le bouton **Fork** en haut à droite.
   * Cela crée une copie du projet sur votre propre compte GitHub afin que vos fichiers et modifications soient sauvegardés automatiquement.
4. **Lancer l'environnement virtuel (Codespace)** :
   * Sur votre dépôt forké (ou sur le dépôt d'origine), cliquez sur le bouton vert **`<> Code`**.
   * Sélectionnez l'onglet **`Codespaces`**.
   * Cliquez sur **`Create codespace on main`**.
5. **Résultat :** Un VS Code s'ouvre directement dans votre navigateur web avec :
   * Un terminal Linux prêt à l'emploi en bas de page.
   * **Docker et Docker Compose déjà installés**.
   * 8 à 16 Go de RAM dans le Cloud (0 Mo de mémoire utilisée sur votre PC !).

> **💡 Pour les séances suivantes :**  
> Retournez sur [github.com/codespaces](https://github.com/codespaces) pour relancer votre machine virtuelle sauvegardée en un clic.

---

## 2. Étape 2 : À quoi servent les outils & Commandes clés du cours

### Lexique des technologies du cours :
* **HDFS (Hadoop Distributed File System) :** Système de fichiers distribué qui découpe vos gros fichiers en blocs (ex: 128 Mo) et les stocke de façon répliquée sur le cluster.
* **YARN (Yet Another Resource Negotiator) :** Le gestionnaire de ressources. C'est le "chef d'orchestre" qui décide sur quelles machines et dans quels conteneurs allouer la mémoire RAM et les CPU pour exécuter vos calculs.
* **MapReduce :** Modèle de calcul en 2 grandes étapes : *Map* (filtrage/transformation par lot) puis *Reduce* (agrégation/calcul des totaux).
* **Spark :** Moteur de calcul moderne en mémoire (RAM), beaucoup plus rapide que MapReduce pour le Machine Learning et les requêtes interactives.
* **Hive :** Entrepôt de données SQL au-dessus de HDFS (permet d'écrire du SQL classique pour interroger des téraoctets de données).
* **HBase :** Base de données NoSQL distribuée orientée colonnes temps-réel.

---

### Commandes indispensables à connaître :

| Action | Commande | Explication |
| :--- | :--- | :--- |
| **Démarrer le cluster** | `docker compose up -d` | Démarre tous les services Big Data en arrière-plan |
| **Vérifier les conteneurs** | `docker ps` | Affiche l'état des conteneurs actifs |
| **Entrer dans le conteneur** | `docker exec -it --user hadoop tp-hadoop bash` | Ouvre une session terminal en tant qu'utilisateur `hadoop` |
| **Lister des fichiers HDFS** | `hdfs dfs -ls /` | Équivalent de `ls` mais dans le cluster HDFS |
| **Créer un dossier HDFS** | `hdfs dfs -mkdir -p /chemin/dossier` | Crée une arborescence dans HDFS |
| **Envoyer un fichier sur HDFS** | `hdfs dfs -put fichier.txt /user/hadoop/` | Copie un fichier local vers le stockage HDFS |
| **Lire un fichier sur HDFS** | `hdfs dfs -cat /user/hadoop/fichier.txt` | Affiche le contenu d'un fichier HDFS |
| **Lister les nœuds YARN** | `yarn node -list` | Vérifie que les NodeManagers sont connectés et sains |
| **Lister les jobs YARN** | `yarn application -list -appStates ALL` | Historique de toutes les applications lancées |
| **Arrêter le cluster** | `docker compose down` | Éteint proprement les conteneurs |

---

### Les interfaces Web du cluster (Dashboards) :
Dans GitHub Codespaces, allez dans l'onglet **Ports** en bas à côté du terminal, et cliquez sur l'icône de globe pour ouvrir le dashboard correspondant :

* **YARN ResourceManager UI :** Port `8088` (Vue de tous les jobs, CPU et RAM consommés)
* **HDFS NameNode UI :** Port `9870` (Visualisation des fichiers et des blocs du cluster)
* **MapReduce History Server :** Port `19888` (Historique des jobs terminés)
* **Spark History Server :** Port `18080` (Suivi des calculs Spark)

---

## 3. Étape 3 : Guide pas-à-pas pour chaque TP (Du TP 01 au TP 08)

---

### 🔹 TP 01 : Big Data Hadoop — Lancement de l'environnement
* **Objectif :** Construire et démarrer le conteneur Docker `tp-hadoop`.
* **Dossier :** `tp/01-big-data-hadoop`
* **Commandes à exécuter :**
  ```bash
  cd tp/01-big-data-hadoop
  # 1. Construire l'image (si première fois)
  docker compose build
  # 2. Démarrer le conteneur
  docker compose up -d
  # 3. Vérifier que le conteneur est "Up"
  docker ps
  # 4. Entrer dans le conteneur
  docker exec -it --user hadoop tp-hadoop bash
  ```

---

### 🔹 TP 02 : HDFS — Stockage distribué
* **Objectif :** Manipuler les blocs, réplications et commandes HDFS.
* **Dossier :** `tp/02-hdfs`
* **Commandes principales :**
  ```bash
  # Dans le conteneur tp-hadoop :
  export USER=$(whoami)
  hdfs dfs -mkdir -p /user/$USER/tp02
  hdfs dfs -put /etc/hosts /user/$USER/tp02/
  hdfs dfs -ls /user/$USER/tp02
  hdfs dfs -cat /user/$USER/tp02/hosts
  ```

---

### 🔹 TP 03 : YARN & MapReduce (Votre devoir noté)
* **Objectif :** Soumettre un traitement distribué MapReduce sur YARN et analyser les ressources.
* **Dossier :** `tp/03-yarn-mapreduce`
* *(Voir la section 4 ci-dessous pour le détail complet du rendu).*

---

### 🔹 TP 04 : Introduction à Apache Spark
* **Objectif :** Découvrir le moteur de calcul en mémoire Spark, manipuler les RDD (Resilient Distributed Datasets) en Python (PySpark).
* **Dossier :** `tp/04-introduction-spark`
* **Commandes principales :**
  ```bash
  # Lancement du shell interactif PySpark
  pyspark --master yarn
  ```
  *(Exécutez vos scripts Spark avec `spark-submit mon_script.py`)*.

---

### 🔹 TP 05 : Spark Use Case (DataFrames & Spark SQL)
* **Objectif :** Manipuler des données structurées avec l'API DataFrame de Spark, effectuer des jointures, filtres et agrégations SQL optimisées.
* **Dossier :** `tp/05-spark-use-case`

---

### 🔹 TP 06 : Hive Database
* **Objectif :** Créer des bases de données et des tables managées / externes au-dessus de HDFS, interroger avec HiveQL.
* **Dossier :** `tp/06-hive-database`
* **Commandes principales :**
  ```bash
  # Connexion au client SQL Hive
  beeline -u jdbc:hive2://localhost:10000 -n hadoop
  ```

---

### 🔹 TP 07 : HBase (Base NoSQL orientée colonnes)
* **Objectif :** Modéliser et manipuler des tables NoSQL avec familles de colonnes.
* **Dossier :** `tp/07-hbase`
* **Commandes principales :**
  ```bash
  # Entrer dans le shell HBase
  hbase shell
  # Exemple : create 'clients', 'infos', 'commandes'
  ```

---

### 🔹 TP 08 : DORA Industrialisation
* **Objectif :** Pipeline complet intégrant ingestion, stockage HDFS, calcul Spark et stockage final pour le cas d'usage financier/réglementaire DORA.
* **Dossier :** `tp/08-dora-industrialisation`

---

## 4. Étape Spéciale : Rendu Devoir TP 03 (Échéance 9 Décembre)

> **Consigne du professeur (Kodjo EDAH) :**  
> Joindre un fichier **PDF** contenant :
> 1. La **capture d'écran Docker** (setup Docker Big Data Lab en fonctionnement).
> 2. La **capture d'écran de l'exécution d'un Job MapReduce**.

### 🛠️ Marche à suivre pas-à-pas :

#### 1. Démarrer le cluster
Ouvrez votre terminal Codespaces :
```bash
cd tp/01-big-data-hadoop
docker compose up -d
```

#### 2. Prendre la CAPTURE D'ÉCRAN N°1 (Docker)
Dans le terminal, tapez :
```bash
docker ps
```
📸 **Faites une capture d'écran** montrant :
* La commande `docker ps`.
* Le conteneur `tp-hadoop` avec le statut `Up` et les ports ouverts (9870, 8088, etc.).

---

#### 3. Entrer dans le conteneur
```bash
docker exec -it --user hadoop tp-hadoop bash
```

#### 4. Préparer les données d'entrée HDFS
Collez ce bloc de commandes pour générer un fichier de logs et l'envoyer dans HDFS :
```bash
export USER=$(whoami)
hdfs dfs -mkdir -p /user/$USER/tp03/input

# Création d'un jeu de logs
cat > logs-mapreduce.txt <<'EOF'
payment-api INFO service started
payment-api WARN slow response
auth-service ERROR invalid token
core-banking INFO batch completed
payment-api ERROR database timeout
auth-service INFO token refreshed
core-banking WARN delayed batch
payment-api INFO request completed
EOF

# Duplication pour simuler un gros fichier
for i in $(seq 1 1000); do cat logs-mapreduce.txt >> logs-mapreduce-large.txt; done

# Envoi sur HDFS
hdfs dfs -put -f logs-mapreduce-large.txt /user/$USER/tp03/input/

# Nettoyage de l'ancien dossier de sortie si besoin
hdfs dfs -rm -r -f /user/$USER/tp03/output-wordcount
```

#### 5. Lancer le Job MapReduce WordCount
Exécutez le calcul :
```bash
hadoop jar $HADOOP_HOME/share/hadoop/mapreduce/hadoop-mapreduce-examples-*.jar wordcount /user/$USER/tp03/input /user/$USER/tp03/output-wordcount
```

#### 6. Prendre la CAPTURE D'ÉCRAN N°2 (Job MapReduce)
📸 **Faites une capture d'écran** montrant :
* La commande `hadoop jar ... wordcount ...`
* Les étapes `map 0% reduce 0%` puis `map 100% reduce 100%`
* La ligne finale indiquant le succès du job (`Job ... completed successfully`).

---

#### 7. Mise en page du document PDF
Ouvrez Google Docs, Word ou LibreOffice :
1. **Titre :** *Compte-Rendu TP 03 — Big Data YARN & MapReduce*
2. **Identification :** Votre Prénom NOM — Master M1 — Enseignant : M. Kodjo EDAH
3. **Section 1 : Validation du Setup Docker Big Data Lab**
   * Collez votre **Capture n°1** (`docker ps`).
   * Courte phrase explicative : *"Le cluster tout-en-un Hadoop/YARN est opérationnel dans le conteneur tp-hadoop."*
4. **Section 2 : Exécution d'un traitement MapReduce sur YARN**
   * Collez votre **Capture n°2** (`hadoop jar ... wordcount`).
   * Courte phrase explicative : *"Soumission et exécution réussie du job MapReduce WordCount orchestré par YARN."*
5. **Exporter au format PDF :** `Rendu_TP03_Nom_Prenom.pdf` et téléversez-le sur la plateforme avant le **9 décembre 2026**.

---

## 5. Astuces & FAQ en cas de problème

* **Q : HDFS est en "Safe Mode" et refuse d'écrire (`Name node is in safe mode`) ?**  
  *Solution :* Tapez `hdfs dfsadmin -safemode leave` dans le conteneur.
* **Q : Le dossier de sortie MapReduce existe déjà (`Output directory ... already exists`) ?**  
  *Solution :* MapReduce refuse d'écraser un dossier existant. Supprimez-le avant de relancer :  
  `hdfs dfs -rm -r -f /user/$USER/tp03/output-wordcount`
* **Q : Comment quitter le conteneur et revenir à la machine hôte ?**  
  *Solution :* Tapez simplement `exit`.
* **Q : Comment libérer la mémoire / éteindre le conteneur quand j'ai fini ?**  
  *Solution :* Dans `tp/01-big-data-hadoop`, tapez `docker compose down`.

