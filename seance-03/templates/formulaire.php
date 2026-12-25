<?php ?>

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

<form action="<?= e(url('/prets/nouveau')) ?>" method="post">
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
