<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: loginadmin.php");
    exit();
}

require 'db.php';
$totalEtudiants = $db->query("SELECT COUNT(*) FROM Etudiant")->fetchColumn();
$totalCours = $db->query("SELECT COUNT(*) FROM Cours")->fetchColumn();
$totalInscriptions = $db->query("SELECT COUNT(*) FROM Inscription")->fetchColumn();
$totalPaiements = $db->query("SELECT COUNT(*) FROM Inscription WHERE paiement='payé'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>
<link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
<style>
.card {
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
</style>

</head>
<body class="bg-light">

<div class="container mt-5">

<h2 class="mb-4">📊 Dashboard Admin</h2>

<div class="row">

<div class="col-md-3">
<div class="card text-center p-3">
<h4>👨‍🎓 Étudiants</h4>
<h2><?= $totalEtudiants ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card text-center p-3">
<h4>📚 Cours</h4>
<h2><?= $totalCours ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card text-center p-3">
<h4>📝 Inscriptions</h4>
<h2><?= $totalInscriptions ?></h2>
</div>
</div>

<div class="col-md-3">
<div class="card text-center p-3">
<h4>💰 Paiements</h4>
<h2><?= $totalPaiements ?></h2>
</div>
</div>

</div>

<hr class="my-5">

<h4>⚡ Accès rapide</h4>

<a href="coursAdmin.php" class="btn btn-primary">Gérer les cours</a>
<a href="etudiants.php" class="btn btn-outline-primary">Gérer les étudiants</a>
<a href="inscriptions.php" class="btn btn-outline-primary">Voir les inscriptions</a>
<a href="deconnecter.php" class="btn btn-danger">🚪 Déconnexion</a>

</div>

</body>
</html>
