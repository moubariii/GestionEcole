<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: MesDemande.php');
    exit();
}

$token = $_POST['csrf_token'] ?? null;
if (!is_string($token) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(403);
    exit('Session expirée. Rechargez la page et réessayez.');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id === false) {
    header('Location: MesDemande.php');
    exit();
}

require 'db.php';

try {
    $db->beginTransaction();
    $select = $db->prepare(
        "SELECT idCours FROM Inscription
         WHERE idInscription = ? AND idEtudiant = ? AND statut = 'en attente' FOR UPDATE"
    );
    $select->execute([$id, $_SESSION['user']['idEtudiant']]);
    $courseId = $select->fetchColumn();

    if ($courseId !== false) {
        $delete = $db->prepare('DELETE FROM Inscription WHERE idInscription = ?');
        $delete->execute([$id]);
        $update = $db->prepare('UPDATE Cours SET places_restantes = places_restantes + 1 WHERE idCours = ?');
        $update->execute([$courseId]);
    }

    $db->commit();
} catch (PDOException $exception) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    error_log($exception->getMessage());
    http_response_code(500);
    exit('Impossible de supprimer cette inscription.');
}

header('Location: MesDemande.php');
exit();
