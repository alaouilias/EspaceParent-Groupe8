<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Avant que RefreshDatabase ne lance migrate:fresh, interdire toute
     * base réelle. Seules les deux configurations de test sont admises.
     */
    public function createApplication()
    {
        $app = parent::createApplication();
        $config = $app['config'];
        $connection = $config->get('database.default');
        $database = $config->get("database.connections.{$connection}.database");
        $url = $config->get("database.connections.{$connection}.url");

        $safe = $app->environment('testing') && empty($url) &&
            (($connection === 'sqlite' && $database === ':memory:') ||
             ($connection === 'mysql' && $database === 'espace_parent_ci_test' && getenv('ESPACE_PARENT_MYSQL_CI') === '1'));

        if (!$safe) {
            throw new \RuntimeException('Tests interdits sur cette base. Utiliser SQLite :memory: ou MySQL espace_parent_ci_test, sans DB_URL et avec APP_ENV=testing. MySQL exige ESPACE_PARENT_MYSQL_CI=1.');
        }

        return $app;
    }
}
