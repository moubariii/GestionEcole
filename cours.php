<?php
require 'db.php';
$sql = 'SELECT * FROM Cours WHERE dateDebut >= CURDATE() ORDER BY dateDebut ASC';
$req = $db->prepare($sql);
$req->execute();
$cours = $req->fetchALL();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>École de langue</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="cours.css">
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <header>
        <a href="login.php">Login Étudiant</a>
        <a href="loginadmin.php">Login Admin</a>
    </header>
    <h1>Liste des cours disponibles : </h1>
    <table>
        <thead>
            <tr>
                <th>Langue</th>
                <th>Niveau</th>
                <th>Prix</th>
                <th>Date début</th>
                <th>Date fin </th>
                <th>Places totales/Place restantes</th>
                <th>etat</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($cours) > 0): ?>
            <?php foreach($cours as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['langue'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= htmlspecialchars($c['niveau'], ENT_QUOTES, 'UTF-8') ?></td>
                <td><?= $c['prix'] ?></td>
                <td><?= $c['dateDebut'] ?></td>
                <td><?= $c['dateFin'] ?></td>
                <td><?= $c['places_total'] ?>/<?= $c['places_restantes'] ?></td>
                <td>
                    <?php if ($c['places_restantes'] > 0): ?>
                    <span>Disponible</span>
                    <?php else: ?>
                    <span >Complet</span>
                    <?php endif; ?>
                </td>
                <?php endforeach; ?>
                <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
