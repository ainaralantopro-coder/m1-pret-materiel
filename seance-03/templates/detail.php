<?php ?>

<div class="mt-2">
    <a href="<?= e(url('/equipements')) ?>" class="text-decoration-none">← Retour à la liste</a>
</div>

<?php if (!$equipement): ?>
    <div class="alert alert-danger mt-3">Équipement introuvable.</div>
<?php else: ?>
    <div class="card mt-3">
        <div class="card-body">
            <h4 class="card-title">
                <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
                <span class="badge <?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
            </h4>

            <?php if ($equipement['etat'] === 'Disponible'): ?>
                <a href="<?= e(url('/prets/nouveau', ['equipement' => (int) $equipement['id']])) ?>" class="btn btn-primary">Emprunter</a>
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
