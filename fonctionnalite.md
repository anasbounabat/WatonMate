# 🚆 Fonctionnalités de WagonMate

Ce document recense l'ensemble des fonctionnalités actuellement implémentées sur la plateforme.

## 🗺️ SnapMap (Carte Interactive)
Le cœur de l'application, permettant une visualisation en temps réel.
- **Localisation des Amis** : Voir la position de vos amis sur la carte avec leur avatar.
- **Mode Fantôme (Ghost Mode) 👻** :
    - Un switch permet de masquer votre position aux autres utilisateurs.
    - Accessible via le menu de voyage rapide (📍).
- **Matching de Trajet** :
    - Si un ami est sur la même ligne et va à la même destination que vous, son avatar s'anime (pulsation verte) et un badge **MATCH** apparaît.
    - Une notification visuelle indique que vous faites route ensemble.
- **RER en Temps Réel (Simulation)** : Visualisation des trains RER A et B se déplaçant sur la carte (données simulées pour la démo).
- **Lieux Personnels** :
    - Boutons rapides (🏠 Maison, 💼 Travail) pour zoomer instantanément sur vos lieux favoris.
- **Barre de Favoris ⭐** :
    - Accès rapide à vos gares ou lignes favorites affichées en haut de la carte.

## 💬 Messagerie & Social
Système de communication intégré pour faciliter les retrouvailles.
- **Discussion Instantanée** :
    - Page dédiée **Messages** listant tous vos amis.
    - Envoi et réception de messages en temps réel (stockés en base de données).
- **Intégration Carte -> Chat** :
    - Depuis la SnapMap, cliquer sur un ami ouvre une info-bulle.
    - Bouton **"Discuter"** : Redirige directement vers la conversation avec cet ami.
    - Bouton **"Proposer"** : Envoie automatiquement un message pré-rempli proposant de faire le trajet ensemble (ex: *"Salut Julie ! Je vois que tu vas aussi à Châtelet..."*).

## 📍 Gestion de Trajet (QuickTravel)
Un panneau de contrôle rapide accessible depuis la carte.
- **Définir son trajet** : Indiquer sa ligne (RER A, B...) et sa destination.
- **Statut** : Ces informations sont partagées avec vos amis pour le matching.

## 🚦 Info Trafic
- Page dédiée affichant l'état du trafic (actuellement simulé/maquette).
- Widget météo intégré.

## 👤 Profil & Compte
- Gestion du compte utilisateur (Nom, Email, Mot de passe).
- Gestion de l'avatar et des coordonnées GPS (Latitude/Longitude).
- Paramétrage des lieux "Maison" et "Travail".

## 🛠️ Technique
- **Base de données SQL** : Gestion des utilisateurs, messages, amitiés et favoris.
- **Authentification** : Sécurisée via Laravel.
- **Livewire** : Pour une expérience utilisateur fluide et dynamique sans rechargement de page.
