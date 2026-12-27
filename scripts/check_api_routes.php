<?php

// Vérifie le contrat de référence à partir de php artisan route:list --json.
$file = $argv[1] ?? '';
if (!is_file($file)) {
    fwrite(STDERR, "Fichier de routes JSON manquant.\n");
    exit(1);
}

try {
    $routes = json_decode(file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    fwrite(STDERR, "Liste de routes non lisible.\n");
    exit(1);
}

$expected = [
    'POST api/login',
    'POST api/logout',
    'GET api/profil',
    'GET api/eleves',
    'GET api/eleves/{id}',
    'GET api/eleves/{id}/notes',
    'GET api/eleves/{id}/absences',
    'GET api/eleves/{id}/emploi-temps',
    'GET api/annonces',
    'GET api/enseignants',
    'GET api/messages',
    'POST api/messages',
];

$actual = [];
foreach ($routes as $route) {
    foreach (explode('|', $route['method'] ?? '') as $method) {
        $actual[] = trim($method).' '.ltrim($route['uri'] ?? '', '/');
    }
}

$missing = array_diff($expected, $actual);
if ($missing) {
    fwrite(STDERR, "Contrat API incomplet :\n".implode("\n", $missing)."\n");
    exit(1);
}
echo "Contrat API : 12 endpoints vérifiés.\n";
