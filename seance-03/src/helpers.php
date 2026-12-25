<?php

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}


function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'bg-success',
        'Prêté'      => 'bg-warning text-dark',
        'En panne'   => 'bg-danger',
        default      => 'bg-secondary',
    };
}


function date_fr(?string $date): string
{
    if ($date === null || $date === '') {
        return '';
    }
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d ? $d->format('d/m/Y') : $date;
}


function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}


function url(string $chemin, array $parametres = []): string
{
    $adresse = URL_BASE . $chemin;
    if (count($parametres) > 0) {
        $adresse .= '?' . http_build_query($parametres);
    }
    return $adresse;
}


function vue(string $gabarit, array $donnees = [], string $titre = NOM_APPLICATION): void
{
    extract($donnees, EXTR_SKIP);

    ob_start();
    require RACINE . '/templates/' . $gabarit . '.php';
    $contenu = ob_get_clean();

    $flash = lire_flash();
    require RACINE . '/templates/layout.php';
}


function rediriger(string $chemin): never
{
    header('Location: ' . url($chemin), true, 303);
    exit;
}


function erreur(int $code, string $message): never
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], 'Erreur ' . $code);
    exit;
}




function flash(string $message): void
{
    $_SESSION['flash'] = $message;
}

function lire_flash(): ?string
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
