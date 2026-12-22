<?php
require_once __DIR__ . '/inc/equipement/fonction.php';
require_once __DIR__ . '/inc/pret/fonction.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
$equipement = $id ? getEquipement($id) : false;

if (!$equipement) {
    http_response_code(404);
} else {
    $prets = getPretsEquipement($equipement['id']);
}

$couleurs = [
    'Disponible' => 'green',
    'Prêté'      => 'yellow',
    'En panne'   => 'red',
];

$titre = 'Détails';
$page_active = '';
require __DIR__ . '/inc/header.php';
?>

  <main class="container my-4">
    <h2>Détails de l'équipement</h2>
    
    <a class="btn btn-sm btn-outline-secondary mb-3" href="liste.php">Retour à la liste</a>

    <?php if (!$equipement): ?>
        <div class="alert alert-danger">Équipement introuvable.</div>
    <?php else: ?>
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                <span><?= htmlspecialchars($equipement['reference']) ?> · <?= htmlspecialchars($equipement['designation']) ?></span>
                <span class="badge" style="background-color: <?= $couleurs[$equipement['etat']] ?>"><?= htmlspecialchars($equipement['etat']) ?></span>
                </div>
                <?php if ($equipement['etat'] == 'Disponible'): ?>
                    <a class="btn btn-sm btn-outline-primary mt-2" href="formulaire.php?equipement=<?= urlencode($equipement['reference']) ?>">Emprunter</a>
                <?php endif; ?>
            </div>
        </div>

        <h3 class="mt-4">Historique des prêts</h3>
        <?php if (count($prets) == 0): ?>
            <p>Aucun prêt.</p>
        <?php else: ?>
            <ul>
                <?php foreach ($prets as $pret): ?>
                    <li>
                        <?= htmlspecialchars($pret['emprunteur']) ?> · <?= htmlspecialchars($pret['date_sortie']) ?> → <?= htmlspecialchars($pret['date_retour_prevue']) ?>
                        <?php if ($pret['date_retour_effective']): ?>
                            · rendu le <?= htmlspecialchars($pret['date_retour_effective']) ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    <?php endif; ?>

  </main>

<?php require __DIR__ . '/inc/footer.php'; ?>
