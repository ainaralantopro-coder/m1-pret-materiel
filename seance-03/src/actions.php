<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo = connecter();

    $q = $_GET['q'] ?? '';
    $q = is_string($q) ? trim($q) : '';

    if ($q === '') {
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    } else {
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
        $stmt->execute(['q' => '%' . $q . '%']);
        $equipements = $stmt->fetchAll();
    }

    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();

    if (!$equipement) {
        erreur(404, 'Équipement introuvable.');
    }

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC');
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();

    vue('detail', ['equipement' => $equipement, 'prets' => $prets], $equipement['reference']);
}

function action_formulaire(): void
{
    $valeurs = [
        'equipement_id'      => (int) filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT),
        'emprunteur'         => '',
        'email'              => '',
        'date_sortie'        => date('Y-m-d'),
        'date_retour_prevue' => '',
        'remarques'          => '',
    ];

    afficher_formulaire($valeurs, []);
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $valeurs = [
        'equipement_id'      => (int) champ_post('equipement_id'),
        'emprunteur'         => champ_post('emprunteur'),
        'email'              => champ_post('email'),
        'date_sortie'        => champ_post('date_sortie'),
        'date_retour_prevue' => champ_post('date_retour_prevue'),
        'remarques'          => champ_post('remarques'),
    ];

    $erreurs = valider_pret($valeurs);

    if (count($erreurs) === 0) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ? AND etat = 'Disponible'");
            $stmt->execute([$valeurs['equipement_id']]);

            if ($stmt->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = "L'équipement choisi n'est plus disponible.";
            } else {
                $stmt = $pdo->prepare(
                    'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour_prevue, :remarques)'
                );
                $stmt->execute([
                    'equipement_id'      => $valeurs['equipement_id'],
                    'emprunteur'         => $valeurs['emprunteur'],
                    'email'              => $valeurs['email'],
                    'date_sortie'        => $valeurs['date_sortie'],
                    'date_retour_prevue' => $valeurs['date_retour_prevue'],
                    'remarques'          => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
                ]);
                $pdo->commit();

                flash('Prêt enregistré.');
                rediriger('/equipements/' . $valeurs['equipement_id']);
            }
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $ex;
        }
    }

    http_response_code(422);
    afficher_formulaire($valeurs, $erreurs);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {

        erreur(409, 'Ce prêt a déjà été rendu le ' . date_fr($pret['date_retour_effective']) . '.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ? AND date_retour_effective IS NULL');
        $stmt->execute([date('Y-m-d'), $id]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
        $stmt->execute([$pret['equipement_id']]);

        $pdo->commit();
    } catch (Throwable $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    flash('Retour enregistré.');
    rediriger('/equipements/' . $pret['equipement_id']);
}


function afficher_formulaire(array $valeurs, array $erreurs): void
{
    $disponibles = connecter()->query(
        "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
    )->fetchAll();

    vue('formulaire', [
        'valeurs'     => $valeurs,
        'erreurs'     => $erreurs,
        'disponibles' => $disponibles,
    ], 'Nouveau prêt');
}


function champ_post(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}


function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

function valider_pret(array $valeurs): array
{
    $erreurs = [];

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    $sortie_ok = date_valide($valeurs['date_sortie']);
    $retour_ok = date_valide($valeurs['date_retour_prevue']);
    if (!$sortie_ok) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!$retour_ok) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if ($sortie_ok && $retour_ok && $valeurs['date_retour_prevue'] < $valeurs['date_sortie']) {
        $erreurs[] = 'La date de retour prévue ne peut pas être antérieure à la date de sortie.';
    }

    if ($valeurs['equipement_id'] === 0) {
        $erreurs[] = 'Choisissez un équipement.';
    } else {
        $stmt = connecter()->prepare('SELECT etat FROM equipements WHERE id = ?');
        $stmt->execute([$valeurs['equipement_id']]);
        $etat = $stmt->fetchColumn();

        if ($etat === false) {
            $erreurs[] = "L'équipement choisi n'existe pas.";
        } elseif ($etat !== 'Disponible') {
            $erreurs[] = "L'équipement choisi n'est pas disponible.";
        }
    }

    return $erreurs;
}
