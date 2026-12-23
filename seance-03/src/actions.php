<?php
function action_accueil(): void  { 
    $pdo = connecter();
    $nombre_par_etat = $pdo->query('SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat ORDER BY etat')->fetchAll(PDO::FETCH_ASSOC);

    vue('accueil', [
        'nombre_par_etat' => $nombre_par_etat,
    ], 'Accueil');
}

function action_liste(): void {
    $q = $_GET['q'] ?? '';

    $pdo = connecter();
    if ($q !== '') {
        $stmt = $pdo->prepare('SELECT * FROM equipements WHERE designation = ? ORDER BY reference');
        $stmt->execute([$q]);
        $equipements = $stmt->fetchAll();
    } else {
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    vue('liste', [
        'equipements' => $equipements,
        'q'           => $q,
    ], 'Équipements');
}

function get_prets_by_equipement_id(int $equipement_id): array {
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$equipement_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function action_detail(int $id): void { 
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    $equipement = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$equipement) {
    erreur(404, 'Équipement introuvable.');
    }
    $prets = get_prets_by_equipement_id($id);

    vue('detail', [
        'equipement' => $equipement,
        'prets'      => $prets,
    ], 'Détail de l\'équipement');
}

function equipements_disponibles(): array {
    return connecter()
        ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
        ->fetchAll();
}

function action_formulaire(): void
{
    $valeurs = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => $_GET['equipement'] ?? '',
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];

    vue('formulaire', [
        'equipements' => equipements_disponibles(),
        'valeurs'     => $valeurs,
        'erreurs'     => [],
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $valeurs = [
        'emprunteur'  => trim($_POST['emprunteur'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'equipement'  => trim($_POST['equipement'] ?? ''),
        'date_sortie' => $_POST['date_sortie'] ?? '',
        'date_retour' => $_POST['date_retour'] ?? '',
        'remarques'   => trim($_POST['remarques'] ?? ''),
    ];

    $erreurs = [];
    $pdo = connecter();

    if ($valeurs['emprunteur'] === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if ($valeurs['email'] !== '' && !filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
        $erreurs[] = 'Les dates de sortie et de retour sont obligatoires.';
    } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
        $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
    }

    $stmt = $pdo->prepare('SELECT id, etat FROM equipements WHERE reference = ?');
    $stmt->execute([$valeurs['equipement']]);
    $equipement = $stmt->fetch();
    if (!$equipement || $equipement['etat'] !== 'Disponible') {
        $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
    }

    if ($erreurs) {
        vue('formulaire', [
            'equipements' => equipements_disponibles(),
            'valeurs'     => $valeurs,
            'erreurs'     => $erreurs,
        ], 'Nouveau prêt');
        return;
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques)
                               VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$valeurs['emprunteur'], $valeurs['email'], $equipement['id'],
                        $valeurs['date_sortie'], $valeurs['date_retour'], $valeurs['remarques']]);

        $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = ?");
        $stmt->execute([$equipement['id']]);

        $pdo->commit();
    } catch (Exception $ex) {
        $pdo->rollBack();
        throw $ex;
    }

    rediriger('/equipements/' . $equipement['id']);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $stmt->execute([$id]);
    $pret = $stmt->fetch();

    if (!$pret) {
        erreur(404, 'Prêt introuvable.');
    }

    if ($pret['date_retour_effective'] === null) {
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('UPDATE prets SET date_retour_effective = ? WHERE id = ?');
            $stmt->execute([date('Y-m-d'), $id]);

            $stmt = $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = ?");
            $stmt->execute([$pret['equipement_id']]);

            $pdo->commit();
        } catch (Exception $ex) {
            $pdo->rollBack();
            throw $ex;
        }
    }

    rediriger('/equipements/' . $pret['equipement_id']);
}

function action_ancienne_liste(): void
{
    $q = $_GET['q'] ?? '';
    rediriger('/equipements' . ($q !== '' ? '?q=' . urlencode($q) : ''), 301);
}

function action_ancien_detail(): void
{
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    if (!$id) {
        erreur(404, 'Équipement introuvable.');
    }
    rediriger('/equipements/' . $id, 301);
}