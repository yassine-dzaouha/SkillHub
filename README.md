# SkillHub

Petite application web pour gérer une liste de compétences (skills).

## Fonctionnalités
- Afficher la liste des compétences
- Ajouter une compétence (nom, catégorie, niveau)
- Modifier une compétence
- Supprimer une compétence

## Technologies
HTML, Tailwind CSS, PHP, MySQL, Docker Compose, phpMyAdmin

## Structure du projet
```
skillhub-php/
├── .env                 # paramètres de la base de données
├── docker-compose.yml   # services web, db et phpmyadmin
├── Dockerfile           # PHP + Apache + extensions MySQL
├── db/
│   ├── schema.sql       # création de la table
│   └── seed.sql         # données d'exemple
└── src/
    ├── db.php           # connexion à la base
    ├── index.php        # afficher la liste
    ├── add.php          # ajouter
    ├── edit.php         # modifier
    └── delete.php       # supprimer
```

## Base de données
Une seule table : `skills`

| Colonne  | Type         | Description |
|----------|--------------|-------------|
| id       | INT          | clé primaire, auto-incrémentée |
| name     | VARCHAR(100) | nom de la compétence |
| category | VARCHAR(100) | catégorie |
| level    | ENUM         | Beginner, Intermediate, Advanced |

## Installation
1. Installer et lancer Docker Desktop.
2. Ouvrir un terminal dans le dossier `skillhub-php`.
3. Lancer : `docker compose up -d --build`
4. Ouvrir le site : http://localhost:8080
5. phpMyAdmin : http://localhost:8081 (identifiants dans `.env`)

## Commandes utiles
- Voir les erreurs : `docker compose logs web`
- Arrêter : `docker compose down`
- Réinitialiser la base (efface les données) : `docker compose down -v`
