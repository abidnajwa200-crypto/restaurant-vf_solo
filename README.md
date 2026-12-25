# Violet Restaurant

Application web de restaurant en PHP / MySQL : les clients consultent le menu et contactent le restaurant, et l'équipe gère les plats depuis un espace réservé.

## Équipe
- Najwa Abid 
## Fonctionnalités
- Visiteur : consulter l'accueil, le menu (avec filtre par catégorie) et la page « À propos », envoyer un message via le formulaire de contact, créer un compte, se connecter.
- Membre connecté : mêmes pages que le visiteur, avec son nom affiché et un bouton de déconnexion. L'accès à l'espace de gestion lui est refusé (erreur 403).
- Administrateur : espace de gestion (`/admin`) avec liste paginée des plats, ajout, modification, suppression (avec confirmation), upload d'image, et lecture / suppression des messages reçus.

## Installation (XAMPP)
1. Copier le dossier dans `htdocs/`.
2. Dans phpMyAdmin, créer la base `restaurant` (interclassement utf8mb4_unicode_ci),
   .
3. Vérifier les paramètres de connexion dans `includes/config.php`
   (par défaut : hôte `localhost`, utilisateur `root`, sans mot de passe, base `restaurant`).
   (ignoré par Git).
4. Ouvrir (http://localhost/final/restaurant/)

*(Optionnel : ouvrir une fois `http://localhost/final/restaurant/telecharger_photos.php` pour enregistrer les photos dans `pics/`, avec internet.)*

## Structure de la base de données
- `categories` : les catégories du menu (Burgers, Pizzas, Pâtes...).
- `plats` : table principale, 12 plats de test (relation avec `categories` : 1-N, un plat appartient à une catégorie, une catégorie contient plusieurs plats ; clé étrangère `plats.categorie_id`, suppression d'une catégorie utilisée refusée).
- `utilisateurs` : comptes avec mot de passe haché et rôle (`admin` ou `client`).
- `messages` : messages envoyés depuis le formulaire de contact.

## Sécurité
Mesures mises en place : requêtes préparées PDO partout, échappement de toutes les sorties HTML, jetons CSRF sur tous les formulaires POST (suppression et déconnexion comprises), mots de passe hachés (`password_hash`), session régénérée à la connexion, contrôle d'accès par rôle sur les pages de gestion, contrôle du type et de la taille des images uploadées (voir AUDIT.md).



## Publier sur GitHub
```bash
git init
git add .
git commit -m "Projet restaurant PHP MySQL"
git branch -M main
git remote add origin https://github.com//abidnajwa200/restaurant-php.git
git push -u origin main
```
