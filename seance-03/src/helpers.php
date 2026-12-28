<?php
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}


function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function url(string $chemin): string
{
    return $chemin;
}


// function erreur(int $code, string $message): void
// {
//     http_response_code($code);
//     $titre = "Erreur $code";
//     $code_aff = $code;
//     $message_aff = $message;
//     require __DIR__ . '/../templates/erreur.php';
//     exit;
// }


function classe_etat(string $etat): string
{
    if ($etat === 'Disponible') {
        return 'bg-success';
    } elseif ($etat === 'Prêté') {
        return 'bg-warning text-dark';
    } elseif ($etat === 'En panne') {
        return 'bg-danger';
    }
    return 'bg-secondary';
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    $fichier = __DIR__ . '/../templates/' . $gabarit . '.php';
    if (!is_file($fichier)) {
        throw new RuntimeException("Gabarit introuvable : $fichier");
    }

    extract($donnees);

    ob_start();
    require $fichier;
    $contenu = ob_get_clean();

    require __DIR__ . '/../templates/layout.php';
}


function rediriger(string $chemin): void
{
    header('Location: ' . $chemin);
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
    exit;
}