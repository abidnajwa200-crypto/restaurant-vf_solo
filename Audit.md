# Audit de sécurité — Violet Restaurant

**Séance 8** · Audit réalisé le 25/12/2026 · PHP 8.3 / MariaDB
Méthode : lecture du code source et tests sur une copie locale (serveur intégré de PHP, pas XAMPP/Apache).

## 1. Protections en place
| Protection | Où |
|---|---|
| Requêtes préparées PDO pour les données saisies | contact, connexion, gestion |
| Échappement HTML des données affichées | fonction `e()` |
| Jeton CSRF | connexion, ajout/modification, suppressions |
| Mot de passe haché et vérifié avec `password_verify` | `admin/login.php` |
| Identifiant de session régénéré à la connexion | `admin/login.php` |
| Accès à la gestion réservé (redirection testée) | `exigerAdmin()` |
| Upload : type MIME réel, 2 Mo max, nom aléatoire | `admin/plat_form.php` |

## 2. Failles et risques
| N° | Gravité | Constat | Vérification | Correction |
|---|---|---|---|---|
| S1 | Élevée | Compte `admin / admin123`, écrit en clair dans un commentaire SQL | Connexion réussie | Changer le mot de passe, retirer le commentaire et le hachage par défaut |
| S2 | Élevée | Aucune limite sur les tentatives de connexion | 10 échecs de suite sans blocage | Compter les échecs et temporiser |
| S3 | Moyenne | Formulaire de contact sans jeton CSRF | Envoi accepté sans jeton | Ajouter `tokenCsrf()` et `verifierCsrf()` |
| S4 | Moyenne | Longueur des champs non contrôlée | Nom de 300 caractères : erreur fatale affichant le chemin du serveur (`display_errors` actif) | `mb_strlen()`, `maxlength`, `display_errors=Off` en production |
| S5 | Moyenne | `sql/restaurant.sql` téléchargeable | HTTP 200 sur le serveur de test | Sortir `sql/` de la racine web ou l'interdire par `.htaccess` |
| S6 | Moyenne | Cookie de session sans `HttpOnly` ni `SameSite` | En-tête `Set-Cookie` observé | `session_set_cookie_params()` avant `session_start()` |
| S7 | Faible | Déconnexion par simple lien GET, sans CSRF | Déconnexion obtenue par GET | Formulaire POST avec jeton |
| S8 | Faible | Champ envoyé sous forme de tableau (`csrf[]`) | `TypeError` fatale | Vérifier `is_string()` |
| S9 | Faible | Pas d'en-têtes de sécurité (CSP, `X-Frame-Options`, `nosniff`) | En-têtes observés | Les ajouter avec `header()` |
| S10 | À prévoir | MySQL en `root` sans mot de passe | `includes/config.php` | Utilisateur dédié hors environnement local |

## 3. Bugs bloquants trouvés pendant l'audit
- **`apropos.php` plante** : `e()` n'est pas défini. Ajouter `require_once __DIR__ . '/includes/fonctions.php';`.
- **L'upload d'image échoue** : le dossier `pics/` est absent de l'archive. Le créer avec un fichier `.gitkeep`.

## 4. Écarts entre le README et le code
Annoncés mais absents : table `categories`, table `utilisateurs` et rôles, création de compte, erreur 403, filtre par catégorie, pagination, `telecharger_photos.php`, 12 plats (il y en a 6). « CSRF sur tous les formulaires POST » est inexact (voir S3).

## 5. Priorités
1. Corriger les deux bugs bloquants.
2. Traiter S1 à S4.
3. Aligner le README sur le code.
4. Traiter S5 à S10.

