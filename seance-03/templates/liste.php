<?php ?>

<h2>Équipements</h2>

<form method="get" action="<?= e(url('/equipements')) ?>" class="row g-2 mb-3" role="search">
    <div class="col-sm-8 col-md-6">
        <label for="q" class="visually-hidden">Rechercher une désignation</label>
        <input type="search" class="form-control" id="q" name="q" value="<?= e($q) ?>"
               placeholder="Rechercher une désignation">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($equipements) === 0): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucun équipement</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($equipements as $eq): ?>
                <tr>
                    <td><?= e($eq['reference']) ?></td>
                    <td><?= e($eq['designation']) ?></td>
                    <td><span class="badge <?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></span></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="<?= e(url('/equipements/' . (int) $eq['id'])) ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>