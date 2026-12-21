# SkillHub — Starter Docker

Environnement de développement PHP 8.4 (Apache), MySQL 8.0 et phpMyAdmin.

## Prérequis

- Docker et Docker Compose

## Démarrage

1. Copier `.env.example` vers `.env` si ce dernier est absent.
2. Modifier le mot de passe MySQL dans `.env`.
3. Démarrer les services : `docker compose up -d`.
4. Installer le pilote PDO MySQL :

   ```bash
   docker compose exec php docker-php-ext-install pdo_mysql
   docker compose restart php
   ```

   Cette installation est à refaire si le conteneur PHP est recréé. Pour une installation reproductible, utiliser un Dockerfile dans une évolution du projet.

## Accès

- PHP : http://localhost:8000
- phpMyAdmin : http://localhost:8081 (utilisateur `root`, mot de passe défini dans `.env`)
- MySQL depuis la machine hôte : `127.0.0.1:3307`
- MySQL depuis PHP : `mysql:3306` (nom du service Docker, pas localhost).

## Développement

Placer les fichiers PHP dans `src/`. Créer la structure et les données de test de la base selon le brief. Ne pas versionner `.env` ni les identifiants réels.

## Arrêt

`docker compose down` arrête les services et conserve les données MySQL.

Attention : `docker compose down -v` supprime également les données du volume.
