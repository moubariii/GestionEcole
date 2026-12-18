<?php
session_start();
if(!isset($_SESSION['user'])){
    header('Location: login.php');
    exit();
}
require 'db.php';
$id = $_SESSION['user']['idEtudiant'];

if (isset($_POST['save'])) {
    $stmt = $db->prepare('UPDATE Etudiant SET nom = ?, email = ?, tel = ? WHERE idEtudiant = ?');
    $stmt->execute([$_POST['nom'], $_POST['email'], $_POST['tel'], $id]);
    $stmt = $db->prepare('SELECT * FROM Etudiant WHERE idEtudiant = ?');
    $stmt->execute([$id]);
    $_SESSION['user'] = $stmt->fetch();
    header('Location: profile.php');
    exit();
}

$sql = "SELECT * FROM Etudiant WHERE idEtudiant = ?";
$req = $db->prepare($sql);
$req->execute([$id]);
$user = $req->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="profile.css">
</head>
<body>
<?php include "header.php"; ?>
<div class="profile-wrapper container mt-2">
    <h2 class="profile-welcome">Bienvenue <?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?></h2>

    <div class="profile-card">
        <div class="profile-field">
            <span class="profile-field-label">Nom</span>
            <span class="profile-field-value"><?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <div class="profile-field">
            <span class="profile-field-label">CIN</span>
            <span class="profile-field-value"><?= htmlspecialchars($user['cin'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <div class="profile-field">
            <span class="profile-field-label">Email</span>
            <span class="profile-field-value"><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
        <div class="profile-field">
            <span class="profile-field-label">Téléphone</span>
            <span class="profile-field-value"><?= htmlspecialchars($user['tel'], ENT_QUOTES, 'UTF-8') ?></span>
        </div>
    </div>

    <form method="post">
        <button class="btn-primary ms-5" name="modifier">Modifier mes informations</button>
    </form>

    <?php if(isset($_POST['modifier'])): ?>
    <div class="edit-card" style="margin-top:1.5rem">
        <h3>Modifier le profil</h3>
        <form method="post">
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="tel" name="tel" value="<?= htmlspecialchars($user['tel'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn-primary ms-5" name="save">Enregistrer</button>
            </div>
        </form>
    </div>
    <?php endif; ?>
</div>
</body>
</html>
