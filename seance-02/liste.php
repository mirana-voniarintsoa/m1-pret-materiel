<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = $_GET['q'] ?? '';
if ($q != '') {
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation = ? ORDER BY reference');
    $stmt->execute([$q]);
    $equipements = $stmt->fetchAll(PDO::FETCH_ASSOC);
} else {
    $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll(PDO::FETCH_ASSOC);
}
$couleurs = [
    'Disponible' => 'green',
    'Prêté'      => 'yellow',
    'En panne'   => 'red',
];

$titre = 'Équipements';
$page_active = 'liste';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h2>Équipements</h2>

    <form action="liste.php" method="get" class="d-flex mb-3">
      <input type="text" name="q" class="form-control me-2" placeholder="Désignation" value="<?= htmlspecialchars($q) ?>">
      <button type="submit" class="btn btn-outline-primary">Rechercher</button>
    </form>

    <?php if (count($equipements) == 0): ?>
      <p>Aucun équipement.</p>
    <?php else: ?>
      <table class="table table-striped table-hover" border="1">
        <thead>
          <tr>
            <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($equipements as $eq): ?>
            <tr>
              <td><?= htmlspecialchars($eq['reference']) ?></td>
              <td><?= htmlspecialchars($eq['designation']) ?></td>
              <td><span class="badge" style="background-color: <?= $couleurs[$eq['etat']] ?>"><?= htmlspecialchars($eq['etat']) ?></span></td>
              <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
