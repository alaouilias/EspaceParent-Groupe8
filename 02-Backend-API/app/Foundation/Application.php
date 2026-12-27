<?php

namespace App\Foundation;

use Illuminate\Foundation\Application as LaravelApplication;

final class Application extends LaravelApplication
{
    // Définir les chemins avant la découverte des paquets et des fournisseurs.
    protected function bindPathsInContainer(): void
    {
        parent::bindPathsInContainer();

        $this->useBootstrapPath($this->basePath('01-Architecture-Database/bootstrap'));
        $this->useConfigPath($this->basePath('01-Architecture-Database/config'));
        $this->useDatabasePath($this->basePath('01-Architecture-Database/database'));
        $this->useStoragePath($this->basePath('01-Architecture-Database/storage'));
        $this->useAppPath($this->basePath('02-Backend-API/app'));
        $this->usePublicPath($this->basePath('04-Frontend/public'));
    }

    public function resourcePath($path = ''): string
    {
        return $this->joinPaths($this->basePath('04-Frontend/resources'), $path);
    }
}
