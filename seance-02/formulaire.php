<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

function champ(string $nom): string
{
    $valeur = $_POST[$nom] ?? '';
    return is_string($valeur) ? trim($valeur) : '';
}

function dateValide(string $date): bool
{
    $d = DateTime::createFromFormat('!Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

$erreurs = [];

$valeurs = [
    'equipement_id'      => (int) filter_input(INPUT_GET, 'equipement', FILTER_VALIDATE_INT),
    'emprunteur'         => '',
    'email'              => '',
    'date_sortie'        => date('Y-m-d'),
    'date_retour_prevue' => '',
    'remarques'          => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valeurs = [
        'equipement_id'      => (int) champ('equipement_id'),
        'emprunteur'         => champ('emprunteur'),
        'email'              => champ('email'),
        'date_sortie'        => champ('date_sortie'),
        'date_retour_prevue' => champ('date_retour_prevue'),
        'remarques'          => champ('remarques'),
    ];


    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (!date_valide($valeurs['date_sortie'])) {
        $erreurs[] = 'La date de sortie est obligatoire.';
    }
    if (!date_valide($valeurs['date_retour_prevue'])) {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    }
    if (date_valide($valeurs['date_sortie']) && date_valide($valeurs['date_retour_prevue'])
        && $valeurs['date_retour_prevue'] < $valeurs['date_sortie']) {
        $erreurs[] = 'La date de retour prévue ne peut pas être antérieure à la date de sortie.';
    }

    $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE id = ?');
    $stmt->execute([$valeurs['equipement_id']]);

    $etat = $stmt->fetchColumn();
    if ($valeurs['equipement_id'] === 0) {
        $erreurs[] = 'Choisissez un équipement.';
    } elseif ($etat === false) {
        $erreurs[] = "L'équipement choisi n'existe pas.";
    } elseif ($etat !== 'Disponible') {
        $erreurs[] = "L'équipement choisi n'est pas disponible.";
    }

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


                header('Location: detail.php?id=' . $valeurs['equipement_id']);
                exit;
            }
        } catch (Throwable $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $ex;
        }
    }
}

$disponibles = $pdo->query(
    "SELECT id, reference, designation FROM equipements WHERE etat = 'Disponible' ORDER BY reference"
)->fetchAll();

$titre = 'Nouveau prêt';
$page_active = 'formulaire.php';
require __DIR__ . '/inc/header.php';
?>

<?php if (count($erreurs) > 0): ?>
    <div class="alert alert-danger">
        <p class="mb-1">Le formulaire contient des erreurs :</p>
        <ul class="mb-0">
            <?php foreach ($erreurs as $erreur): ?>
                <li><?= e($erreur) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if (count($disponibles) === 0): ?>
    <div class="alert alert-warning">Aucun équipement n'est disponible pour le moment.</div>
<?php endif; ?>

<form action="formulaire.php" method="post">
    <div class="mb-3">
        <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
        <input type="text" class="form-control" id="emprunteur" name="emprunteur"
               value="<?= e($valeurs['emprunteur']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="email" class="form-label">E-mail</label>
        <input type="email" class="form-control" id="email" name="email"
               value="<?= e($valeurs['email']) ?>" required>
    </div>

    <div class="mb-3">
        <label for="equipement_id" class="form-label">Équipement</label>
        <select class="form-select" id="equipement_id" name="equipement_id" required>
            <option value="">Choisir un équipement</option>
            <?php foreach ($disponibles as $eq): ?>
                <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $valeurs['equipement_id'] ? 'selected' : '' ?>>
                    <?= e($eq['reference']) ?> · <?= e($eq['designation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" class="form-control" id="date_sortie" name="date_sortie"
                   value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>

        <div class="col-md-6 mb-3">
            <label for="date_retour_prevue" class="form-label">Retour prévu</label>
            <input type="date" class="form-control" id="date_retour_prevue" name="date_retour_prevue"
                   value="<?= e($valeurs['date_retour_prevue']) ?>" required>
        </div>
    </div>

    <div class="mb-3">
        <label for="remarques" class="form-label">Remarques</label>
        <textarea class="form-control" id="remarques" name="remarques" rows="3"><?= e($valeurs['remarques']) ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>
<?php require __DIR__ . '/inc/footer.php'; ?>