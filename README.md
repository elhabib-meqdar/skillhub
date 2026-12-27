# SkillHub --- Gestion du catalogue des formations

SkillHub est une application web de gestion d'un catalogue de
formations. Elle permet au gestionnaire de consulter les formations,
d'afficher leurs détails, d'en ajouter, de les modifier et de les
supprimer.


## Présentation

Le projet vise à remplacer une gestion du catalogue effectuée dans des
fichiers Excel par une application centralisée, simple et responsive.
Les formations sont stockées dans MySQL et manipulées en PHP natif avec
PDO.

## Fonctionnalités

-   Consulter les formations sous forme de cartes.
-   Consulter la fiche détaillée d'une formation.
-   Ajouter une formation avec validation des champs côté serveur.
-   Modifier une formation existante.
-   Supprimer une formation après confirmation.
-   Afficher des indicateurs dans le tableau de bord.
-   Rechercher et filtrer les formations (fonctionnalité à
    finaliser/vérifier).

## Technologies utilisées

-   **PHP natif** --- traitement côté serveur.
-   **MySQL 8** --- stockage des données.
-   **PDO** --- connexion et requêtes préparées.
-   **HTML5** --- structure des pages.
-   **Tailwind CSS** --- mise en forme responsive.
-   **JavaScript** --- interactions côté navigateur.
-   **Docker / Docker Compose** --- environnement de développement
    conteneurisé.
-   **Jira** --- organisation et suivi des tâches.

## Structure du projet



skillhub/
├── database/
│   ├── schema.sql
│   └── seed.sql
├── src/
│   ├── ajouter.php
│   ├── cards.php
│   ├── dashboard.php
│   ├── db.php
│   ├── detail.php
│   ├── index.php
│   ├── kqpi.php
│   ├── modification.php
│   ├── suprimer.php
│   └── tri.php
├── .env
├── .env.example
├── .gitignore
├── compose.yaml
├── Dockerfile
├── .dockerignore
└── README.md




-----------------------------------------------------------------------

## Base de données

La base de données contient trois tables :

-   **categories** : les catégories de formation ;
-   **formateurs** : les informations des formateurs ;
-   **formations** : les informations principales des formations.

La table `formations` contient notamment un identifiant, un intitulé,
une description, les identifiants de catégorie et de formateur, un
niveau, une durée, un prix, une date de début, un nombre de places, une
URL d'image, un statut et une date de création.

Les clés étrangères relient `formations.categorie_id` à `categories.id`
et `formations.formateur_id` à `formateurs.id`.

## Installation

### Prérequis

-   Docker et Docker Compose ;
-   ou PHP avec l'extension PDO MySQL et MySQL 8.

### Avec Docker Compose

1.  Clonez ou récupérez le projet.

2.  Placez-vous à la racine du dossier `skillhub`.

3.  Créez votre fichier `.env` à partir de `.env.example`, puis
    renseignez les paramètres nécessaires.

4.  Démarrez les conteneurs :

    ``` bash
    docker compose up -d --build
    ```

5.  Vérifiez que la base `skillhub_db` est créée.

6.  Si l'initialisation SQL n'est pas automatisée par Docker, exécutez
    `database/schema.sql`, puis `database/seed.sql`.

7.  Ouvrez l'application avec l'adresse locale et le port définis dans
    `compose.yaml`.

### Configuration PDO

Dans l'environnement Docker du projet, le nom d'hôte MySQL utilisé
depuis le conteneur PHP est généralement le nom du service MySQL défini
dans `compose.yaml` (dans la configuration partagée précédemment :
`mysql`).

Vérifiez que `src/db.php` récupère les paramètres depuis l'environnement
plutôt que de contenir un mot de passe en dur. Ne publiez jamais le vrai
fichier `.env` sur GitHub.

## Sécurité et validation

Le projet utilise ou doit respecter les pratiques suivantes :

-   requêtes préparées PDO (`prepare()` et `execute()`) pour les données
    variables ;
-   échappement des données affichées dans le HTML avec
    `htmlspecialchars()` ;
-   validation côté serveur des champs reçus par `$_POST` ;
-   vérification des identifiants reçus par `$_GET` ou `$_POST` ;
-   méthode POST pour l'ajout, la modification et la suppression ;
-   configuration de PDO avec `PDO::ERRMODE_EXCEPTION` ;
-   exclusion du fichier `.env` du dépôt Git.

La validation côté serveur reste obligatoire même si les champs HTML
utilisent `required`, `min` ou `type="url"`.

## Gestion du projet --- Jira

Le projet est suivi dans Jira à l'aide de tâches et de sous-tâches. La
capture du tableau Jira présentée dans la documentation du projet permet
de visualiser l'organisation du travail.

> Remplacez l'image ci-dessous par la capture du tableau Jira si vous
> souhaitez afficher le tableau Jira dans cette section.





## Améliorations à vérifier

1.  **Valeurs ENUM cohérentes :** le schéma SQL définit `Intermediaire`
    et `Annule`, tandis que certains libellés des formulaires peuvent
    afficher `Intermédiaire` et `Annulé`. Les valeurs envoyées à MySQL
    doivent correspondre exactement aux valeurs définies dans les ENUM.
2.  **Validation des dates :** vérifier côté serveur que `date_debut`
    est une date réelle au format attendu.
3.  **Catégories et formateurs :** vérifier que les identifiants reçus
    existent réellement en base avant l'insertion ou la modification.
4.  **Recherche, tri et filtres :** vérifier que les formulaires
    transmettent leurs valeurs et que les requêtes SQL appliquent
    effectivement les critères.
5.  **Messages flash :** utiliser les sessions PHP pour afficher les
    confirmations après redirection.
6.  **Suppression :** vérifier que l'identifiant est valide et qu'une
    confirmation est demandée avant l'envoi du formulaire.
7.  **Nommage :** vérifier si `kqpi.php` doit être renommé avec un nom
    qui décrit clairement sa responsabilité.

## Auteur

MEQDAR ELHABIB

Projet réalisé dans le cadre du brief de développement Back-End
**SkillHub**.
