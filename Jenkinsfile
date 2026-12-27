/*
 * Groupe 8 : intégration continue.
 * Agent Linux avec PHP >= 8.4.1, Composer, Node, PDO SQLite et PDO MySQL.
 * Aucun déploiement, aucune opération sur une base de production.
 */
pipeline {
    agent any

    options {
        skipDefaultCheckout(true)
        disableConcurrentBuilds()
        timeout(time: 25, unit: 'MINUTES')
        timestamps()
    }

    parameters {
        booleanParam(name: 'RUN_MYSQL_TESTS', defaultValue: true,
                     description: 'Validation MySQL sur la base dédiée espace_parent_ci_test.')
        string(name: 'MYSQL_HOST', defaultValue: '127.0.0.1', description: 'Hôte MySQL joignable depuis l’agent.')
        string(name: 'MYSQL_PORT', defaultValue: '3306', description: 'Port MySQL.')
    }

    environment {
        APP_ENV = 'testing'
        APP_DEBUG = 'false'
        CACHE_STORE = 'array'
        SESSION_DRIVER = 'array'
        QUEUE_CONNECTION = 'sync'
    }

    stages {
        stage('GitHub - récupération du code') {
            steps {
                deleteDir()
                checkout scm
                sh 'git rev-parse --short HEAD'
                sh 'mkdir -p build/ci'
            }
        }

        stage('Composer - dépendances') {
            steps {
                sh '''
                    set -eu
                    php --version
                    composer --version
                    node --version
                    cp .env.example .env
                    composer validate --no-check-publish
                    composer install --no-interaction --prefer-dist --no-progress
                    composer check-platform-reqs
                    php artisan key:generate --force
                    php artisan config:clear
                    php artisan route:clear
                    php artisan view:clear
                '''
            }
        }

        stage('PHP, JavaScript et contrat REST') {
            steps {
                sh '''
                    set -eu
                    find 02-Backend-API/app 01-Architecture-Database/bootstrap 01-Architecture-Database/config 01-Architecture-Database/database 02-Backend-API/routes 03-Tests-Integration/tests 03-Tests-Integration/scripts -type f -name "*.php" -print0 | xargs -0 -n 1 php -l
                    find 04-Frontend/public/js 04-Frontend/resources/js -type f -name "*.js" -print0 | xargs -0 -r -n 1 node --check
                    php artisan view:cache
                    find 01-Architecture-Database/storage/framework/views -type f -name "*.php" -print0 | xargs -0 -r -n 1 php -l
                    php artisan view:clear
                    php artisan route:list --path=api --json > build/ci/routes-api.json
                    php 03-Tests-Integration/scripts/check_api_routes.php build/ci/routes-api.json
                '''
            }
        }

        stage('PHPUnit - SQLite isolée') {
            steps {
                sh 'vendor/bin/phpunit --configuration phpunit.xml --log-junit build/ci/junit-sqlite.xml'
            }
        }

        stage('PHPUnit - MySQL dédié') {
            when { expression { params.RUN_MYSQL_TESTS } }
            steps {
                // Créer ce credential Jenkins de type Username with password.
                withCredentials([usernamePassword(credentialsId: 'espace-parent-mysql-ci',
                    usernameVariable: 'DB_USERNAME', passwordVariable: 'DB_PASSWORD')]) {
                    withEnv([
                        "DB_HOST=${params.MYSQL_HOST}",
                        "DB_PORT=${params.MYSQL_PORT}",
                        'DB_CONNECTION=mysql',
                        'DB_DATABASE=espace_parent_ci_test',
                        'DB_URL=',
                        'ESPACE_PARENT_MYSQL_CI=1'
                    ]) {
                        sh '''
                            set -eu
                            php artisan config:clear
                            vendor/bin/phpunit --configuration phpunit.mysql.xml --log-junit build/ci/junit-mysql.xml
                        '''
                    }
                }
            }
        }

        stage('Bilan') {
            steps {
                script {
                    if (params.RUN_MYSQL_TESTS) {
                        currentBuild.description = 'SQLite + MySQL : tests terminés'
                    } else {
                        currentBuild.description = 'SQLite uniquement - validation MySQL manquante'
                        echo 'Ce build rapide ne valide pas MySQL et ne suffit pas à la remise finale.'
                    }
                }
            }
        }
    }

    post {
        always {
            junit testResults: 'build/ci/junit-*.xml', allowEmptyResults: true
            archiveArtifacts artifacts: 'build/ci/routes-api.json,build/ci/junit-*.xml', allowEmptyArchive: true
        }
    }
}
