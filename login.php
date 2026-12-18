<?php
session_start();
require 'db.php';

$error = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $sql = "SELECT * FROM Etudiant WHERE login = ?";
    $req = $db->prepare($sql);
    $req->execute([$_POST['login']]);

    $user = $req->fetch();

    if($user && $_POST['password'] == $user['password']){
        session_regenerate_id(true);
        $_SESSION = ['user' => $user];
        header("Location: profile.php");
        exit();
    }else{
        $error = "Login ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
  <div class="login-container">
    <div class="login-header">
      <h1>Espace étudiant</h1>
      <p>Connectez-vous à votre compte</p>
    </div>

    <form method="POST">

      

      <div class="form-group">
        <label>Identifiant</label>
        <div class="input-wrapper">
          <input type="text" name="login" placeholder="Votre identifiant" required>
        </div>
      </div>

      <div class="form-group">
        <label>Mot de passe</label>
        <div class="input-wrapper">
          <input type="password" name="password" placeholder="Votre mot de passe" required>
        </div>
        <?php if($error): ?>
        <div class="error-message"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>
      </div>

      <button type="submit" class="btn-submit">Se connecter</button>
    </form>

    <p class="login-footer">Accès réservé aux étudiants inscrits</p>
    <a class="login-home" href="index.php">Accueil</a>
  </div>
</body>
</html>
