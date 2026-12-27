<?php

$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';

// Le TestCase de Laravel cherche bootstrap/app.php sous APP_BASE_PATH.
// L'application conserve la racine du dépôt pour Composer et le fichier .env.
$_ENV['APP_BASE_PATH'] = $root.'/01-Architecture-Database';
