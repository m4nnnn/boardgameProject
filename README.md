# GameHub

Application web de gestion de catalogue de jeux de société et de réservation de soirées, développée avec **Symfony** et **MySQL**

---

## Fonctionnalités principales

### Espace Visiteurs

- Consultation du catalogue complet des jeux de société avec leurs caractéristiques (catégorie, nombre de joueurs, durée moyenne, âge minimum).
- Accès à la fiche détaillée de chaque jeu, incluant la liste des prochaines soirées programmées (date, heure, salle, places restantes) et les avis des joueurs.

### Espace Membre (`ROLE_USER`)

- Inscription, connexion et déconnexion sécurisées.
- Réservation d'une place à une soirée jeux (avec vérification côté serveur de la capacité maximale, prévention des doublons et protection CSRF).
- Consultation et annulation de ses réservations depuis la page **Mes réservations**.
- Publication d'un avis (note de 1 à 5 et commentaire) sur chaque jeu du catalogue.

### Espace Administrateur (`ROLE_ADMIN`)

- Gestion complète (CRUD) des **catégories** de jeux.
- Gestion complète (CRUD) des **jeux de société**.
- Gestion complète (CRUD) des **soirées jeux** (association à un jeu, date/heure, salle et nombre de participants maximum).

---

## Stack technique

- **Back-End :** PHP 8.x, Symfony (Twig, Doctrine ORM, Security, Form, Validator, AssetMapper)
- **Base de données :** MySQL
- **Front-End :** HTML5, CSS3 , Bootstrap 5.3
- **Conception :** Merise (MCD, MLD, MPD)

---

## Architecture de la base de données

Le modèle relationnel repose sur 6 entités principales :

- `User` : comptes utilisateurs et rôles (`ROLE_USER`, `ROLE_ADMIN`)
- `Category` : catégories de jeux (Stratégie, Ambiance, Famille, etc.)
- `Game` : fiches descriptives des jeux de société
- `GameNight` : sessions de jeu planifiées (date, salle, capacité maximale)
- `Reservation` : inscriptions des utilisateurs aux soirées jeux
- `Review` : notes et commentaires laissés par les utilisateurs sur les jeux

---

## Installation en local

### 1. Prérequis

- PHP 8.2 ou supérieur
- Composer
- Serveur MySQL / MariaDB (ex. MAMP, XAMPP, Laragon ou Docker)
- Symfony CLI (recommandé)

### 2. Cloner le projet et installer les dépendances

```bash
git clone [https://github.com/m4nnnn/boardgameProject.git](https://github.com/m4nnnn/boardgameProject.git)
cd boardgameProject
composer install
