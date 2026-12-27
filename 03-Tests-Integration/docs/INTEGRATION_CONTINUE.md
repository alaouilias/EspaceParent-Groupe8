# Validation et intégration continue

## Livrables intégrés
- 23 méthodes de test PHPUnit : Web, REST, confidentialité, modèles, migrations et calcul de moyenne.
- Collection Postman de recette : 24 requêtes ordonnées couvrant les 12 endpoints et des cas d'erreur. L'ancienne collection de référence reste inchangée.
- Vérification du contrat HTTP (méthodes + URI), syntaxe PHP, compilation Blade, JavaScript.
- Jenkinsfile déclaratif (Groovy), Composer, tests SQLite et MySQL, rapports JUnit et archivage de la liste réelle des routes.
- Garde-fou : RefreshDatabase ne peut s'exécuter que dans un environnement testing, sur SQLite en mémoire ou sur la base MySQL dédiée espace_parent_ci_test avec opt-in explicite. Aucun test sur la base de démonstration ou de production.

**État réel de vérification :** les requêtes et scripts ont été inspectés statiquement ; JSON et XML ont été vérifiés, tout JavaScript et les scripts de test Postman ont passé node --check. PHP, MySQL, Composer et un serveur Jenkins n'étant pas disponibles pendant la préparation, aucun résultat PHPUnit, Postman ou Jenkins exécuté n'est revendiqué.

## 1. Validation locale du projet

Installer PHP >= 8.4.1, Composer, MySQL et les extensions PHP requises par Composer. Vérifier notamment pdo_mysql et pdo_sqlite. Installer Node si nécessaire pour le contrôle JavaScript. Créer une base locale vide espace_parent et réaliser l'installation du README (ne jamais employer une base réelle).

```bash
php artisan route:list --path=api
php artisan test
```

Les tests ordinaires utilisent SQLite :memory:, pas la base application. Pour générer une preuve JUnit :

```bash
mkdir -p build/ci
vendor/bin/phpunit --configuration phpunit.xml --log-junit build/ci/junit-sqlite.xml
php artisan route:list --path=api --json > build/ci/routes-api.json
php 03-Tests-Integration/scripts/check_api_routes.php build/ci/routes-api.json
```

Sous Windows, utiliser `php vendor/bin/phpunit` si nécessaire et créer le dossier build/ci avant de lancer les commandes.

### Vérification MySQL
Le projet doit être démontré sur MySQL. Pour les tests automatisés MySQL, créer une seconde base distincte nommée espace_parent_ci_test, réservée aux tests. Créer un compte SQL dédié, non administrateur, avec droits uniquement sur cette base. **RefreshDatabase peut effacer les tables de cette base de test. Ne jamais pointer les tests vers une base contenant de vraies données ni utiliser le compte root sur Jenkins.**

Exemple de création (dans phpMyAdmin ou un client MySQL, avec un compte administrateur ; remplacer le mot de passe et l'hôte par vos valeurs privées) :

```sql
CREATE DATABASE IF NOT EXISTS espace_parent_ci_test
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'espace_parent_ci'@'localhost' IDENTIFIED BY '<MOT_DE_PASSE_PRIVE>';
GRANT ALL PRIVILEGES ON espace_parent_ci_test.* TO 'espace_parent_ci'@'localhost';
```

Si Jenkins se trouve sur un autre poste, créer le compte pour l'hôte de l'agent autorisé, sans ouvrir MySQL à Internet. Ne jamais publier le véritable mot de passe. Les paramètres de connexion sont fournis à Jenkins via Credentials (voir section 3).

Pour une exécution locale, configurer dans le shell DB_HOST, DB_PORT, DB_USERNAME et DB_PASSWORD avec le compte de test ; définir aussi ESPACE_PARENT_MYSQL_CI=1. Ne pas ajouter ces valeurs privées au dépôt. Puis exécuter :

```bash
php artisan config:clear
vendor/bin/phpunit --configuration phpunit.mysql.xml --log-junit build/ci/junit-mysql.xml
```

La configuration impose le nom exact espace_parent_ci_test. Si la garde de sécurité refuse la base, corriger la configuration, ne pas la désactiver.

## 2. Recette API dans Postman

1. Préparer la base locale de démonstration du README avec ApiDemoSeeder ; démarrer php artisan serve.
2. Importer 03-Tests-Integration/Postman/Validation_Groupe8.postman_collection.json.
3. Vérifier base_url = http://127.0.0.1:8000. Les deux comptes sont uniquement fictifs.
4. Lancer toute la collection dans le Runner, dans l'ordre et une fois à la fois. Les réponses mémorisent les IDs dynamiquement ; les jetons sont révoqués à la déconnexion et les variables nettoyées.
5. Contrôler les codes 200, 201, 204, 401, 403, 404 et 422. Les tests vérifient notamment identité, périmètre des données et moyenne. Exporter le résultat ou prendre une capture sans jeton.
6. Si la collection est interrompue avant la déconnexion, révoquer les jetons de démonstration et vider les variables. Ne pas publier une collection réexportée avec un jeton actif.

La collection contient des écritures de messages fictifs. Ne jamais l'exécuter sur une vraie base. Sur une base de démonstration nouvellement seedée, les deux familles disposent chacune d'un élève avec une moyenne 16/20. Pour éviter le throttling lors de répétitions rapides du login, attendre avant une nouvelle exécution.

Optionnel avec Newman installé : lancer depuis la racine, serveur Laravel local démarré :

```bash
newman run 03-Tests-Integration/Postman/Validation_Groupe8.postman_collection.json
```

## 3. GitHub et Jenkins (configuration réelle à effectuer)

### GitHub
Exécuter les commandes depuis la racine du dépôt. Sur GitHub, ouvrir Actions puis Validation Laravel pour consulter les résultats de la branche ou de la demande de fusion. Exclure .env, vendor, node_modules, logs, bases locales et rapports générés. Ajouter les quatre membres comme collaborateurs avec les droits nécessaires.

### Jenkins
Prérequis sur l'agent Linux : PHP >=8.4.1, Composer, Git, Node, pdo_sqlite, pdo_mysql, extensions PHP requises, et accès à MySQL. Plugins : Pipeline, Git, Credentials Binding, JUnit, Timestamper. Un seul job à la fois doit utiliser la base MySQL dédiée. Lors d'un changement d'agent, vérifier les versions et les extensions disponibles. Le pipeline utilise des commandes sh ; sur Windows prévoir un agent Linux/WSL configuré.

1. Installer/démarrer Jenkins sur une machine du groupe.
2. Dans Manage Jenkins > Credentials, créer un credential « Username with password » avec le compte SQL de la base de test. ID : espace-parent-mysql-ci.
3. Si le dépôt GitHub est privé, configurer séparément des credentials GitHub à accès minimal pour le checkout.
4. New Item > Pipeline (par exemple EspaceParent-Groupe8).
5. Pipeline > Definition : Pipeline script from SCM ; SCM : Git ; URL : votre dépôt GitHub ; branch : */main (ou la branche d'intégration) ; Script Path : Jenkinsfile. Enregistrer.
6. Build with Parameters. RUN_MYSQL_TESTS=true pour la remise, MYSQL_HOST et MYSQL_PORT selon le serveur joignable depuis l'agent. Le premier démarrage d'un nouveau job peut d'abord servir à enregistrer ses paramètres.
7. Le pipeline récupère le code, installe les dépendances, contrôle PHP/JS/Blade, vérifie le contrat API, exécute les tests SQLite puis MySQL et publie les résultats JUnit.
8. En cas d'erreur, lire le Console Output, corriger sur une branche et relancer. Ne pas ignorer les tests échoués. Une exécution RUN_MYSQL_TESTS=false n'est qu'une vérification rapide et ne prouve pas la compatibilité MySQL.
9. Conserver le numéro du build vert avec RUN_MYSQL_TESTS=true, la révision Git, les rapports JUnit et le résultat de la collection Postman. Masquer tout identifiant sensible dans les captures.

Aucun déploiement automatique n'est réalisé : la consigne demande l'intégration continue, pas un hébergement de production. Si un webhook GitHub est configuré, protéger son accès avec les paramètres de sécurité appropriés ; un déclenchement manuel suffit pour la démonstration.

## 4. Conditions de remise finale
- Tous les tests PHP réussissent sur SQLite ET MySQL.
- Les 24 requêtes Postman réussissent sur la base seedée.
- Tests navigateur (connexion, parent A/B, tableau de bord, consultation, messagerie, déconnexion), validation responsive ordinateur/téléphone, contrôles CSRF en conditions normales.
- Une exécution Jenkins réussie sur la révision finale ; preuves renseignées dans 03-Tests-Integration/docs/RECETTE_FINALE.md.
- Dépôt final partagé avec MOUADOUD90. Aucun secret ni donnée réelle publiée.

Les tests Laravel désactivent normalement la protection CSRF pendant les requêtes de test : les tests PHPUnit ne prouvent donc pas à eux seuls le bon fonctionnement du CSRF en navigateur réel. Vérifier le formulaire, la présence des jetons et le refus d'une soumission non protégée dans un environnement local normal.
