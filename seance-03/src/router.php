<?php
function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;
    $methodes_autorisees = [];

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match($motif, $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            $methodes_autorisees[] = $methode_route;
            continue;
        }

        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }

    if ($chemin_connu) {
        header('Allow: ' . implode(', ', array_unique($methodes_autorisees)));
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}
