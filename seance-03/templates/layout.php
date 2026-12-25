<?php

    $liens = [
        '/'              => 'Accueil',
        '/equipements'   => 'Équipements',
        '/prets/nouveau' => 'Nouveau prêt',
    ];

    $chemin = chemin_courant();
    $actif = function (string $lien) use ($chemin): bool {
        return $lien === '/' ? $chemin === '/' : ($chemin === $lien || str_starts_with($chemin, $lien . '/'));
    };
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(url('/css/style.css')) ?>" rel="stylesheet">
</head>
<body>
    <header class="container mt-4">
        <nav class="navbar navbar-expand-md px-3 rounded navbar-pret">
            <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Afficher la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <div class="navbar-nav gap-3">
                    <?php foreach ($liens as $lien => $libelle): ?>
                        <?php if ($actif($lien)): ?>
                            <a class="nav-link active" aria-current="page" href="<?= e(url($lien)) ?>"><?= e($libelle) ?></a>
                        <?php else: ?>
                            <a class="nav-link" href="<?= e(url($lien)) ?>"><?= e($libelle) ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-4">
        <?php if ($flash !== null): ?>
            <div class="alert alert-success" role="status"><?= e($flash) ?></div>
        <?php endif; ?>

        <?= $contenu ?>
    </main>

    <footer class="container mt-5">
        <p class="text-center text-muted">© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
