<?php
include __DIR__ . '/inc/equipement/fonction.php';
session_start();
$equipements = getEquipementsDisponibles();
if (isset($_SESSION['donnees'])) {
    $donnees = $_SESSION['donnees'];
} else {
    $donnees = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];
}
if (isset($_GET['equipement'])) {
    $donnees['equipement'] = $_GET['equipement'];
}

$titre = 'Nouveau prêt';
$page_active = 'formulaire';
require __DIR__ . '/inc/header.php';
?>

    <?php if (!empty($_SESSION['erreurs'])): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
            <?php foreach ($_SESSION['erreurs'] as $err): ?>
                <li><?= htmlspecialchars($err) ?></li>
            <?php endforeach; ?>
            </ul>
        </div>
        <?php unset($_SESSION['erreurs']); ?>
    <?php endif; ?>

    <main class="container my-4">
        <h2>Nouveau prêt</h2>
            <form action="./inc/pret/traitement.php" method="post">

            <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
            <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= htmlspecialchars($donnees['emprunteur']) ?>" required>

            <label for="email" class="form-label">E-mail</label>
            <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($donnees['email']) ?>" required>

            <label for="equipement" class="form-label">Équipement</label>
            <select id="equipement" name="equipement" class="form-select" value="<?= htmlspecialchars($donnees['equipement']) ?>" required>
                <option value="" disabled <?= $donnees['equipement'] == '' ? 'selected' : '' ?>>-- Sélectionnez un équipement --</option>
                <?php foreach ($equipements as $eq): ?>
                    <option value="<?= htmlspecialchars($eq['reference']) ?>" <?= $eq['reference'] == $donnees['equipement'] ? 'selected' : '' ?>><?= htmlspecialchars($eq['designation']) ?></option>
                <?php endforeach; ?>
            </select>

            <div class="row">
                <div class="col-md-6">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= htmlspecialchars($donnees['date_sortie']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= htmlspecialchars($donnees['date_retour']) ?>" required>
                </div>
            </div>

            <label for="remarques" class="form-label">Remarques</label>
            <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= htmlspecialchars($donnees['remarques']) ?></textarea>

            <button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
            </form>

    </main>

<?php require __DIR__ . '/inc/footer.php'; ?>