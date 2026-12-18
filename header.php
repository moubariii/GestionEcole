<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="header.css">
</head>
<body>
    <header class='nav-bar'>
        <div>
            <h4>EcoleLangue</h4>
            <?php if(isset($_SESSION['user'])): ?>
            <nav>
                <a href="profile.php">Profile</a>
                <a href="inscription.php">Inscription</a>
                <a href="MesDemande.php">Mes demande</a>               
                <a href="deconnecter.php">Déconnecter</a>
            </nav>
            <?php endif; ?>
        </div>
    </header>
</body>
</html>
