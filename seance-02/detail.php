<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$id = $_GET['id'];

$equipement = false;
$prets = [];

if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch();
}

if ($equipement) {
    $stmt = $pdo->prepare(
        'SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC, id DESC'
    );
    $stmt->execute([$id]);
    $prets = $stmt->fetchAll();
} else {
    http_response_code(404);
}

$titre = $equipement ? $equipement['reference'] : 'Équipement introuvable';
$page_active = 'liste.php';
require __DIR__ . '/inc/header.php';
?>

<div class="mt-2">
    <a href="liste.php" class="text-decoration-none">← Retour à la liste</a>
</div>

<?php if (!$equipement): ?>
    <div class="alert alert-danger mt-3">Équipement introuvable.</div>
<?php else: ?>
    <div class="card mt-3">
        <div class="card-body">
            <h4 class="card-title">
                <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
                <span><?= e($equipement['etat']) ?></span>
            </h4>

            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>" class="btn btn-primary">Emprunter</a>
            <?php endif; ?>
        </div>
    </div>

    <h4 class="mt-4">Historique des prêts</h4>

    <?php if (count($prets) === 0): ?>
        <p class="text-muted">Aucun prêt enregistré.</p>
    <?php else: ?>
        <ul class="list-group mt-3">
            <?php foreach ($prets as $pret): ?>
                <li class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <strong><?= e($pret['emprunteur']) ?></strong>
                        (<?= e($pret['email']) ?>) ·
                        <?= e($pret['date_sortie']) ?> → <?= e($pret['date_retour_prevue']) ?>
                        <?php if ($pret['date_retour_effective'] !== null): ?>
                            <span class="text-success">· rendu le <?= e($pret['date_retour_effective']) ?></span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark">En cours</span>
                        <?php endif; ?>
                        <?php if ($pret['remarques'] !== null && $pret['remarques'] !== ''): ?>
                            <br><small class="text-muted"><?= e($pret['remarques']) ?></small>
                        <?php endif; ?>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
<?php endif; ?>
<?php require __DIR__ . '/inc/footer.php'; ?>