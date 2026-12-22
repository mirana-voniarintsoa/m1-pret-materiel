<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($titre) ?> | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <header>
        <h1>Prêt de matériel</h1>
        <nav class="navbar navbar-expand-lg">
            <a class="navbar-brand" href="index.php">Prêt Matériel</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link<?= $page_active == 'liste' ? ' active' : '' ?>" <?= $page_active == 'liste' ? 'aria-current="page"' : '' ?> href="liste.php">Équipements</a></li>
                    <li class="nav-item"><a class="nav-link<?= $page_active == 'formulaire' ? ' active' : '' ?>" <?= $page_active == 'formulaire' ? 'aria-current="page"' : '' ?> href="formulaire.php">Nouveau prêt</a></li>
                </ul>
            </div>
        </nav>
    </header>
