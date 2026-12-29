<?php
$chemin = chemin_courant();
$actif = function (string $prefixe) use ($chemin): string {
    if ($prefixe === '/') {
        return $chemin === '/' ? 'active' : '';
    }
    return str_starts_with($chemin, $prefixe) ? 'active' : '';
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre ?? NOM_APPLICATION) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="./../css/style.css" rel="stylesheet">
</head>
<body>

    <nav class="navbar navbar-expand-md navbar-light bg-light">
        <div class="container">
        <a class="navbar-brand" href="<?= e(url('/')) ?>"><?= e(NOM_APPLICATION) ?></a>
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navPrincipale"
                aria-controls="navPrincipale" aria-expanded="false" aria-label="Basculer la navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navPrincipale">
            <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <a class="nav-link <?= $actif('/') ?>" href="<?= e(url('/')) ?>">Accueil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $actif('/equipements') ?>" href="<?= e(url('/equipements')) ?>">Équipements</a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?= $actif('/prets') ?>" href="<?= e(url('/prets/nouveau')) ?>">Nouveau prêt</a>
            </li>
            </ul>
        </div>
        </div>
    </nav>

  <main class="container py-4">

  <?php var_dump(isset($contenu)); ?>

  </main>

  <footer class="text-center text-muted py-3 border-top">
    <p class="mb-0">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>