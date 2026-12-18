<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: loginadmin.php");
    exit();
}

require 'db.php';
$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;
if ($id && $action) {
    if ($action == "valider") {
        $sql = "UPDATE Inscription SET statut = 'confirmé' WHERE idInscription = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
    }

    if ($action == "annuler") {
        $sql = "UPDATE Inscription SET statut='annulé' WHERE idInscription=?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
    }
    if ($action == "pay") {
        $sql = "UPDATE Inscription SET paiement = 'payé' WHERE idInscription = ?";
        $stmt = $db->prepare($sql);
        $stmt->execute([$id]);
    }
}
header("Location: Coursnonvalide.php");
exit();
