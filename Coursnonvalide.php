<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: loginadmin.php');
    exit();
}

require 'db.php';
$sql = "SELECT i.*, c.langue, c.niveau FROM Inscription i 
        JOIN Cours c ON i.idCours = c.idCours WHERE i.statut = 'en attente' ORDER BY i.dateInscription ASC";
$stmt = $db->prepare($sql);
$stmt->execute();
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Demandes en attente</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body>
    <?php include 'headerAdmin.php'; ?>
<h2 class="text-center my-4">Les demandes d'inscription (En attente)</h2>
<table class="table table-bordered text-center">
    <thead class="table-dark">
        <tr>
            <th>Cours</th>
            <th>Date de la demande</th>
            <th>Statut</th>
            <th>Paiement</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php if (count($inscriptions) > 0): ?>
            <?php foreach ($inscriptions as $i): ?>
                <tr>
                    <td><?= $i['langue'] ?> (<?= $i['niveau'] ?>)</td>
                    <td><?= $i['dateInscription'] ?></td>
                    <td>
                        <span class="badge bg-warning text-dark">
                            <?= $i['statut'] ?>
                        </span>
                    </td>
                    <td>
                        <span class="badge <?= $i['paiement'] == 'payé' ? 'bg-success' : 'bg-danger' ?>">
                            <?= $i['paiement'] ?>
                        </span>
                    </td>
                    <td>
                        <a href="action_inscription.php?id=<?= $i['idInscription'] ?>&action=valider"
                            class="btn btn-success btn-sm">
                            Valider
                        </a>
                        <a href="action_inscription.php?id=<?= $i['idInscription'] ?>&action=annuler"
                            class="btn btn-primary btn-sm">
                            Annuler
                        </a>
                        <a href="action_inscription.php?id=<?= $i['idInscription'] ?>&action=pay"
                            class="btn btn-warning btn-sm">
                            Payé
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">Aucune demande en attente</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</body>
</html>
