<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}


function erreur(int $code, string $message): void
{
    http_response_code($code);
    $titre = "Erreur $code";
    $code_aff = $code;
    $message_aff = $message;
    require __DIR__ . '/../templates/erreur.php';
    exit;
}