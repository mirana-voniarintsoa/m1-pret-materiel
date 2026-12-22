<?php
session_start();
require_once __DIR__ . '/../equipement/fonction.php';
require_once __DIR__ . '/fonction.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $erreurs     = [];
    $emprunteur  = trim($_POST['emprunteur'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $equipement  = trim($_POST['equipement'] ?? '');
    $date_sortie = $_POST['date_sortie'] ?? '';
    $date_retour = $_POST['date_retour'] ?? '';
    $remarques   = trim($_POST['remarques'] ?? '');

    if (empty($emprunteur)) {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (empty($date_sortie) || empty($date_retour)) {
        $erreurs[] = 'Les dates de sortie et de retour sont obligatoires.';
    } elseif ($date_retour < $date_sortie) {
        $erreurs[] = 'La date de retour ne peut pas être antérieure à la date de sortie.';
    }
    if (empty($equipement) || !isDisponible($equipement)) {
        $erreurs[] = "L'équipement sélectionné n'est pas disponible.";
    }

    if (!empty($erreurs)) {
        $_SESSION['erreurs'] = $erreurs;
        $_SESSION['donnees'] = $_POST;
        header('Location: ../../formulaire.php');
        exit;
    }

    $equipement_id = insererPret($emprunteur, $email, $equipement, $date_sortie, $date_retour, $remarques);

    header('Location: ../../detail.php?id=' . $equipement_id);
    exit;
}

header('Location: ../../formulaire.php');
exit;