<?php
require_once __DIR__ . '/../db.php';

function insererPret($emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques) {
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT id FROM equipements WHERE reference = ?');
    $stmt->execute([$equipement]);
    $equipement_id = $stmt->fetchColumn();

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$emprunteur, $email, $equipement_id, $date_sortie, $date_retour, $remarques]);

        $stmt = $pdo->prepare('UPDATE equipements SET etat = "Prêté" WHERE reference = ?');
        $stmt->execute([$equipement]);

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }

    return $equipement_id;
}

function getPretsEquipement($equipement_id) {
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC');
    $stmt->execute([$equipement_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
