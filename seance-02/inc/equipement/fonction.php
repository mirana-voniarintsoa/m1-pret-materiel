<?php
require_once __DIR__ . '/../db.php';

function getListeEquipements() {
    $pdo = connecter();
    return $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll(PDO::FETCH_ASSOC);
}

function getEquipementsDisponibles() {
    $pdo = connecter();
    return $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll(PDO::FETCH_ASSOC);
}

function getNombreParEtat() {
    $pdo = connecter();
    return $pdo->query('SELECT etat, COUNT(*) AS nb FROM equipements GROUP BY etat ORDER BY etat')->fetchAll(PDO::FETCH_ASSOC);
}

function getEquipement($id) {
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function isDisponible($reference) {
    $pdo = connecter();
    $stmt = $pdo->prepare('SELECT etat FROM equipements WHERE reference = ?');
    $stmt->execute([$reference]);
    $etat = $stmt->fetchColumn();
    return $etat == 'Disponible';
}