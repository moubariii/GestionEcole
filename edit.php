<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];

    $sql = "UPDATE Etudiant SET nom=?, email=?, tel=? WHERE idEtudiant=?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$nom, $email, $tel, $user['idEtudiant']]);

   
    $stmt = $db->prepare("SELECT * FROM Etudiant WHERE idEtudiant=?");
    $stmt->execute([$user['idEtudiant']]);
    $_SESSION['user'] = $stmt->fetch();

    header("Location: profile.php");
    exit();
}
?>

<form method="POST">
    <input type="text" name="nom" value="<?= $user['nom']; ?>" required><br>
    <input type="email" name="email" value="<?= $user['email']; ?>" required><br>
    <input type="text" name="tel" value="<?= $user['tel']; ?>" required><br>
    <button type="submit">Modifier</button>
</form>
