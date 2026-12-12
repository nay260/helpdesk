
 Revue de sécurité – TP5

 1. Protection contre les injections SQL

Les requêtes SQL utilisent PDO avec prepare() et execute() pour les données variables.

Statut : Fonctionnel.

 2. Protection contre les failles XSS

La fonction htmlspecialchars() est utilisée dans public/index.php pour sécuriser l'affichage des données.

Statut : Fonctionnel sur la page d'accueil.

3. Validation des données

Le TicketService vérifie que le titre n'est pas vide et que la description contient au moins 10 caractères.

La classe Validator existe également, mais elle n'est pas encore intégrée au parcours de création.

Statut : Partiel.

  4. Protection CSRF

La classe Csrf permet de générer et vérifier un jeton CSRF.

Cependant, aucun formulaire de modification ou de suppression ne l'utilise actuellement.

Statut : Non intégré.

5. Gestion des mots de passe

L'application utilise password_hash() et password_verify() pour gérer les mots de passe.

Statut : Fonctionnel dans le service d'authentification.

 6. Gestion des erreurs

La page d'accueil affiche un message générique en cas d'erreur de chargement des tickets.

Statut : Partiel.

 7. Conclusion

Les principales protections contre les injections SQL et les failles XSS sont présentes.

Certaines protections, notamment CSRF, restent à intégrer dans les formulaires de l'application.
