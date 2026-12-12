Helpdesk – Application de gestion des tickets

Présentation

Helpdesk est une application PHP permettant de gérer les demandes d'assistance informatique.

Elle permet notamment de consulter les tickets enregistrés dans une base de données MySQL.

Technologies utilisées

PHP 8.4

MySQL

PDO

HTML / CSS

Bootstrap 5

Git

Prérequis

WampServer

PHP 8.4

MySQL

Un navigateur web

Installation

Cloner le projet :

git clone URL_DU_DEPOT 

Créer une base de données nommée helpdesk.

Importer le fichier database/schema.sql dans MySQL ou phpMyAdmin.

Vérifier la configuration de connexion à la base de données dans src/Database/Database.php.

Configuration locale actuelle :

Hôte : 127.0.0.1

Port : 3306

Base : helpdesk

Utilisateur : root

Lancement

Depuis le dossier du projet, exécuter :

php -S localhost:8000 -t public

Puis ouvrir :

http://localhost:8000

Fonctionnalités disponibles

Connexion à la base de données MySQL avec PDO.

Consultation de la liste des tickets.

Affichage des informations des tickets.

Validation du titre et de la description dans le service.

Interface avec Bootstrap 5.

Sécurité

Requêtes préparées PDO.

Protection de l'affichage avec htmlspecialchars().

Hachage des mots de passe avec password_hash().

Vérification des mots de passe avec password_verify().

Classes de validation et de protection CSRF disponibles.

Certaines protections ne sont pas encore intégrées à l'interface.

Architecture

src/Entities : entités de l'application.

src/Repositories : accès aux données.

src/Services : logique métier.

src/Controllers : contrôleurs.

src/Security : outils de sécurité.

src/Database : connexion à la base de données.

public : interface web.

database : scripts SQL.

docs : documentation du projet.

tests : tests.

examples : exemples d'utilisation.