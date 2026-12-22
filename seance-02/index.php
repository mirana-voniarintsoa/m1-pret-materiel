<?php
require_once __DIR__ . '/inc/equipement/fonction.php';

$stats = getNombreParEtat();

$titre = 'Accueil';
$page_active = '';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h2>Tableau de bord</h2>
    <table class="table">
      <thead>
        <tr><th>État</th><th>Nombre</th></tr>
      </thead>
      <tbody>
        <?php foreach ($stats as $s): ?>
          <tr>
            <td><?= htmlspecialchars($s['etat']) ?></td>
            <td><?= (int) $s['nb'] ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p><a href="liste.php">Voir les équipements</a></p>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
