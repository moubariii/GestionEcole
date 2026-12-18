<?php
if (!isset($_SESSION['admin'])) {
    return;
}
?>
<style>
        header{
    background:#2c3e50;
    padding:15px;
    display:flex;
    justify-content:center;
    gap:12px;
    flex-wrap:wrap;
    width: 100%;
}
header a{
    color:white;
    text-decoration:none;
    font-size:18px;
    font-weight:bold;
    padding:8px 15px;
    border-radius:5px;
    transition:0.3s;
}

header a:hover{
    background:#3498db;
}
header a:last-child:hover{
    background: #dc3545;
}
</style>
    <header>
            <a href="dashbord.php">Dashbord</a>
            <a href="Coursnonvalide.php" >Validé</a>
            <a href="inscriptions.php">Inscriptions</a>
            <a href="coursAdmin.php">Cours</a>
            <a href="etudiants.php">Etudiants</a>
            <a href="deconnecter.php">Déconnecter</a>
    </header>
