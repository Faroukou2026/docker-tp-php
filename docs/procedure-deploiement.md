# Procédure de déploiement

## Lancement
Récupérer les deux images publiées :

    docker pull faroukou/mon-app-php:1.0.0
    docker pull faroukou/mon-app-php:1.1.0
    docker tag faroukou/mon-app-php:1.0.0 mon-app-php:1.0.0
    docker tag faroukou/mon-app-php:1.1.0 mon-app-php:1.1.0
    cp .env.example .env

## Mise à jour vers 1.1.0
    sed -i 's/^APP_VERSION=.*/APP_VERSION=1.1.0/' .env
    docker compose up -d

## Rollback vers 1.0.0
    sed -i 's/^APP_VERSION=.*/APP_VERSION=1.0.0/' .env
    docker compose up -d

Ne pas ajouter --build : l'ancienne version serait reconstruite
avec le code actuel.

## Vérification et diagnostic
    docker compose ps
    docker compose images
    docker compose logs --tail 30 web
    curl http://localhost:8080/health.php

## Nettoyage
    docker compose down
    docker image rm mon-app-php:1.0.0 mon-app-php:1.1.0
