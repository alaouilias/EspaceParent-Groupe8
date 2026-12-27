# Espace Parent — Groupe 8

Application Laravel de suivi scolaire. Les quatre contributions sont intégrées. Le portail utilise Blade et les sessions Web. L’API REST utilise Sanctum. Le groupe doit confirmer les résultats des tests en environnement réel.

### Démarrer sur un poste local

Prérequis : PHP >= 8.4.1, Composer, MySQL (PDO MySQL), extensions PHP requises par Laravel, notamment PDO SQLite pour les tests automatisés. Les versions verrouillées sont Laravel 13.46.0 et Sanctum 4.5.0.

1. Décompresser le ZIP. Ouvrir le dossier contenant `artisan` dans VS Code.
2. Créer une nouvelle base MySQL vide appelée `espace_parent` dans MySQL ou phpMyAdmin. Ne pas utiliser une base existante que vous souhaitez conserver.
3. Copier `.env.example` vers `.env` (`cp .env.example .env` sous macOS/Linux, `copy .env.example .env` sous Windows cmd). Adapter DB_DATABASE, DB_USERNAME et DB_PASSWORD à votre configuration locale.
4. Exécuter, depuis le dossier du projet :

```bash
composer install
php artisan key:generate
php artisan migrate
php artisan db:seed --class=ApiDemoSeeder
php artisan route:list --path=api
php artisan serve
```

Sanctum est déjà déclaré dans Composer et sa migration est incluse : ne pas réexécuter `install:api`, ni copier une ancienne archive. Ne pas utiliser `migrate:fresh` sur une base contenant des données à conserver.

Navigateur : http://127.0.0.1:8000/login

Compte fictif pour développement local uniquement : `parent1@example.test`, mot de passe `Demo123456!`.
Un second compte fictif `parent2@example.test` sert aux tests de confidentialité. Les identifiants numériques dépendent de la base. Les comptes ne doivent pas être utilisés en production.

Le Web fonctionne avec des vues Blade, Bootstrap 5.3.3 via CDN, CSS et JavaScript publics. Internet est nécessaire pour les ressources Bootstrap CDN. Pas de compilation Vite/NPM nécessaire pour les vues actuellement utilisées.

### Contrat technique à conserver
- Web : formulaires POST protégés par CSRF, session `parent_id`, middleware `verifier.parent`; les contrôleurs transmettent les données à Blade.
- API : JSON, Sanctum, jetons Bearer expirant après 24 h, middleware de contrôle parent. Contrat détaillé dans [docs/CONTRAT_API.md](docs/CONTRAT_API.md).
- Même modèle de données MySQL et mêmes règles de gestion. Aucun compte enseignant/admin authentifiable ni module devoir/notification autonome dans le périmètre officiel.
- Les tables Laravel de sessions, cache, jobs, users et jetons sont techniques, distinctes des 13 tables métier. Les comptes utilisés sont dans `parent`, pas `users`.

### Vérifier avant fusion

Sur une branche de travail, lancer `php artisan test` et suivre [les contrôles Jenkins et Postman](docs/INTEGRATION_CONTINUE.md). Le workflow GitHub Actions vérifie aussi les vues et la suite PHPUnit sur MySQL isolé lors des push et pull requests. Jenkins reste prévu pour la remise.

Tester la connexion, le changement d’enfant, les filtres et la messagerie sur ordinateur et mobile. Compléter [la fiche de recette](docs/RECETTE_FINALE.md) après exécution. Utiliser le [contrat API](docs/CONTRAT_API.md) pour les clients REST.

Ne pas publier de secrets, données réelles ou jetons. Partager le dépôt final avec MOUADOUD90.
