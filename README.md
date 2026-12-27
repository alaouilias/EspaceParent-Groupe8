# Espace Parent — Groupe 8

Ce portail Laravel permet aux parents de consulter les notes, les absences et l’emploi du temps de leurs enfants, de lire les annonces et de contacter les enseignants.

## Organisation du projet

| Dossier | Contenu |
| --- | --- |
| [01-Architecture-Database](01-Architecture-Database/) | [Initialisation](01-Architecture-Database/bootstrap/app.php), [configuration](01-Architecture-Database/config/), [migrations MySQL](01-Architecture-Database/database/migrations/), données de démonstration et stockage Laravel. |
| [02-Backend-API](02-Backend-API/) | [Modèles Eloquent](02-Backend-API/app/Models/), [contrôleurs](02-Backend-API/app/Http/Controllers/), services, middlewares et [routes web et REST](02-Backend-API/routes/). |
| [03-Tests-Integration](03-Tests-Integration/) | [Tests PHPUnit](03-Tests-Integration/tests/), [collections Postman](03-Tests-Integration/Postman/), vérification des routes et [documentation technique](03-Tests-Integration/docs/). |
| [04-Frontend](04-Frontend/) | [Vues Blade](04-Frontend/resources/views/), HTML5, Bootstrap, [CSS et JavaScript publics](04-Frontend/public/), configuration Vite et dépendances npm. |

Les commandes PHP et Composer se lancent à la racine du dépôt. La [classe Application](02-Backend-API/app/Foundation/Application.php) indique à Laravel où trouver les dossiers. Les configurations de PHPUnit, le [Jenkinsfile](Jenkinsfile) et le [workflow GitHub Actions](.github/workflows/validation.yml) restent à la racine ou à l’emplacement attendu par leur outil.

**Si le projet est déjà installé**, conserver le fichier `.env` et la clé existante. Depuis la racine, exécuter `composer install` pour actualiser les chemins, puis `php artisan config:clear` et `php artisan view:clear`. Aucune migration supplémentaire n’est nécessaire pour ce déplacement. Si le poste contient des fichiers utilisateurs dans l’ancien `storage/app/`, les sauvegarder puis les transférer vers `01-Architecture-Database/storage/app/` avant de relancer le portail. Pour Apache ou Nginx, utiliser uniquement `04-Frontend/public/` comme racine web.

## Première installation

Installer PHP 8.4.1 ou supérieur, Composer, MySQL et les extensions PHP du projet, dont PDO MySQL et PDO SQLite pour les tests. Les versions verrouillées sont Laravel 13.46.0 et Sanctum 4.5.0.

1. Cloner le dépôt ou extraire l’archive. Ouvrir un terminal dans le dossier contenant `artisan`.
2. Créer une nouvelle base MySQL vide appelée `espace_parent` dans MySQL ou phpMyAdmin. Ne pas utiliser une base existante que vous souhaitez conserver.
3. Copier `.env.example` vers `.env` (`cp .env.example .env` sous macOS/Linux, `copy .env.example .env` sous Windows cmd). Adapter DB_DATABASE, DB_USERNAME et DB_PASSWORD à votre configuration locale.
4. Exécuter les commandes suivantes depuis la racine du dépôt.

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed --class=ApiDemoSeeder
php artisan route:list --path=api
php artisan serve
```

Sanctum et sa migration sont déjà inclus. Ne pas utiliser `migrate:fresh` sur une base contenant des données à conserver.

Ouvrir [la page de connexion](http://127.0.0.1:8000/login).

Pour la démonstration locale, se connecter avec `parent1@example.test` et le mot de passe fictif `Demo123456!`.
Un second compte fictif `parent2@example.test` sert aux tests de confidentialité. Les identifiants numériques dépendent de la base. Les comptes ne doivent pas être utilisés en production.

Le Web fonctionne avec des vues Blade, Bootstrap 5.3.3 via CDN, CSS et JavaScript publics. Internet est nécessaire pour les ressources Bootstrap CDN. Les vues actuelles fonctionnent sans compilation. Pour utiliser Vite, lancer `npm install` puis `npm run build` depuis `04-Frontend/`.

## Contrat technique
- **Web** · Les contrôleurs transmettent les données à Blade. Le middleware `verifier.parent` contrôle la session `parent_id`. Les formulaires POST utilisent la protection CSRF.
- **API REST** · Sanctum vérifie les jetons Bearer, qui expirent après 24 h. Le [contrat API](03-Tests-Integration/docs/CONTRAT_API.md) décrit les 12 routes et les réponses JSON.
- Même modèle de données MySQL et mêmes règles de gestion. Aucun compte enseignant/admin authentifiable ni module devoir/notification autonome dans le périmètre officiel.
- Les tables Laravel de sessions, cache, jobs, users et jetons sont techniques, distinctes des 13 tables métier. Les comptes utilisés sont dans `parent`, pas `users`.

## Vérifications

Sur une branche de travail, lancer `php artisan test` et suivre [les contrôles Jenkins et Postman](03-Tests-Integration/docs/INTEGRATION_CONTINUE.md). GitHub Actions vérifie les routes, les vues Blade, la page de connexion et les ressources publiques, puis lance PHPUnit sur SQLite et MySQL lors des envois de code et demandes de fusion.

Tester la connexion, le changement d’enfant, les filtres et la messagerie sur ordinateur et mobile. Compléter [la fiche de recette](03-Tests-Integration/docs/RECETTE_FINALE.md) après exécution. Utiliser le [contrat API](03-Tests-Integration/docs/CONTRAT_API.md) pour les clients REST.

Ne pas publier de secrets, données réelles ou jetons. Partager le dépôt final avec MOUADOUD90.
