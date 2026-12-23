<?php
$chemin = chemin_courant();

function lien_actif(string $chemin, string $prefixe): string
{
    return str_starts_with($chemin, $prefixe) ? ' active' : '';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
  <header>
    <h1><?= e(NOM_APPLICATION) ?></h1>
    <nav class="navbar navbar-expand-lg">
      <a class="navbar-brand" href="<?= url('/') ?>">Prêt Matériel</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Ouvrir le menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link<?= lien_actif($chemin, '/equipements') ?>" href="<?= url('/equipements') ?>">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link<?= lien_actif($chemin, '/prets/nouveau') ?>" href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <main class="container my-4">
    <?= $contenu ?>
  </main>

  <footer class="text-body-secondary text-center border-top mt-auto pt-3">
    <p>© 2026 ITUniversity</p>
  </footer>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>