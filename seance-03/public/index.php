<?php
// header('Content-Type: text/plain; charset=UTF-8');

// echo 'Méthode : ' . $_SERVER['REQUEST_METHOD'] . "\n";
// echo 'URI      : ' . $_SERVER['REQUEST_URI'] . "\n";
// echo 'Chemin   : ' . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) . "\n";
// echo 'Requête  : ' . ($_SERVER['QUERY_STRING'] ?? '') . "\n";



require __DIR__ . '/../src/config.php';
require __DIR__ . '/../src/db.php';
require __DIR__ . '/../src/helpers.php';
require __DIR__ . '/../src/router.php';
require __DIR__ . '/../src/actions.php';


register_shutdown_function(function () {
    $log = RACINE . '/data/acces.log';
    $code = http_response_code();
    if ($code === false) {
        $code = 200;
    }

    $ligne = date('Y-m-d H:i:s')
        . ' | ' . $_SERVER['REQUEST_METHOD']
        . ' | ' . chemin_courant()
        . ' | ' . ($_SERVER['QUERY_STRING'] ?? '')
        . ' | ' . $_SERVER['REMOTE_ADDR']
        . ' | ' . $code
        . "\n";

    file_put_contents($log, $ligne, FILE_APPEND);
});

$routes = require __DIR__ . '/../src/routes.php';

repartir($_SERVER['REQUEST_METHOD'], chemin_courant(), $routes);