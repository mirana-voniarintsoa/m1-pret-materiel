<?php
function e(?string $texte = null): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES | ENT_SUBSTITUTE);
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'green',
        'Prêté'      => 'yellow',
        'En panne'   => 'red',
        default      => 'gray',
    };
}

function vue(string $gabarit, array $donnees = [], string $titre = ''): void
{
    extract($donnees);
    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();
    require RACINE . '/templates/layout.php';
}

function rediriger(string $chemin, int $code = 302): void
{
    header('Location: ' . url($chemin), true, $code);
    exit;
}

function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}

function url(string $chemin): string
{
    return $chemin;
}