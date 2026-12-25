<?php

$titre = $titre ?? 'Prêt de matériel';
$page_active = $page_active ?? '';

$liens = [
    'index.php'      => 'Accueil',
    'liste.php'      => 'Équipements',
    'formulaire.php' => 'Nouveau prêt',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre) ?> | Prêt de matériel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <header class="container mt-4">
        <nav class="navbar navbar-expand-md px-3 rounded navbar-pret">
            <a class="navbar-brand" href="index.php">Prêt de matériel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                    aria-controls="menu" aria-expanded="false" aria-label="Afficher la navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <div class="navbar-nav gap-3">
                    <?php foreach ($liens as $fichier => $libelle): ?>
                        <?php if ($fichier === $page_active): ?>
                            <a class="nav-link active" aria-current="page" href="<?= e($fichier) ?>"><?= e($libelle) ?></a>
                        <?php else: ?>
                            <a class="nav-link" href="<?= e($fichier) ?>"><?= e($libelle) ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-4">
