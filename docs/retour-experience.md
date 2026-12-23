# Retour d'expérience

Cette activité m'a permis de comprendre concrètement la conteneurisation.
Ma première difficulté a été matérielle : le processeur de mon PC ne prend pas
en charge la virtualisation, donc Docker Desktop ne pouvait pas fonctionner.
Après vérification avec le Gestionnaire des tâches et la commande systeminfo,
j'ai informé mon tuteur, qui a autorisé l'utilisation de GitHub Codespaces.

J'ai appris la différence entre une image, qui est un modèle, et un conteneur,
qui est une instance en fonctionnement. Le test avec curl dans Alpine l'a bien
montré : le programme installé a disparu avec le conteneur.

J'ai ensuite écrit un Dockerfile pour une application PHP servie par Apache,
avec un contrôle de santé. Le bind mount m'a permis de voir mes modifications
sans reconstruire l'image, tandis que COPY produit une image stable pour la
livraison.

J'ai rencontré des erreurs utiles. La construction a échoué parce que info.php
n'existait pas encore. Docker utilisait aussi un autre compte que le mien avant
ma reconnexion. Lire attentivement les messages m'a aidé à les corriger.

Enfin, avec Docker Compose et Docker Hub, j'ai déployé la version 1.1.0 puis je
suis revenu à la version 1.0.0. Je retiens qu'un tag précis et une image
conservée permettent un retour arrière rapide et fiable.
