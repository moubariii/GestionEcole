<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: loginadmin.php');
    exit();
}

require 'db.php';
$sql = "SELECT i.*, c.langue, c.niveau FROM Inscription i JOIN Cours c ON i.idCours = c.idCours
 ORDER BY i.dateInscription ASC";
$req = $db->prepare($sql);
$req->execute();
$inscriptions = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscriptions</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'headerAdmin.php'; ?>
<h2>Les demandes d'inscription</h2>
<table class="table table-bordered text-center">
    <thead>
        <tr>
            <th>Cours</th>
            <th>Date de la demande</th>
            <th>Statut</th>
            <th>Paiement</th>
     
        </tr>
    </thead>
    <tbody>
        <?php if (count($inscriptions) > 0): ?>
            <?php foreach ($inscriptions as $i): ?>
                <tr>
                    <td><?= $i['langue'] ?> (<?= $i['niveau'] ?>)</td>
                    <td><?= $i['dateInscription'] ?></td>
                    <td><?= $i['statut'] ?></td>
                    <td><?= $i['paiement'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Aucune demande</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</body>
</html>
