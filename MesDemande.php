<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
require 'db.php';
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$idEtudiant = $_SESSION['user']['idEtudiant'];
$sql = "SELECT i.*, c.langue, c.niveau FROM Inscription i JOIN Cours c ON i.idCours = c.idCours
WHERE i.idEtudiant = ? ORDER BY i.dateInscription DESC";
$req = $db->prepare($sql);
$req->execute([$idEtudiant]);
$inscriptions = $req->fetchAll(PDO::FETCH_ASSOC);
?>
<?php include 'header.php'; ?>
<h2>Mes demandes d'inscription</h2>
<table class="table table-bordered text-center">
    <thead>
        <tr>
            <th>Cours</th>
            <th>Date de la demande</th>
            <th>Statut</th>
            <th>Paiement</th>
            <th>Action</th>
        </tr>
    </thead>
           <tbody>
             <?php if (count($inscriptions) > 0): ?>
               <?php foreach ($inscriptions as $i): ?>
                 <tr>
                    <td><?= htmlspecialchars($i['langue'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($i['niveau'], ENT_QUOTES, 'UTF-8') ?>)</td>
                    <td><?= $i['dateInscription'] ?></td>
                    <td><?= $i['statut'] ?></td>
                    <td><?= $i['paiement'] ?></td>
                    <td>
                        <?php if ($i['statut'] == 'en attente'): ?>
                            <form method="post" action="delete.php" onsubmit="return confirm('Supprimer cette inscription ?');">
                                <input type="hidden" name="id" value="<?= (int) $i['idInscription'] ?>">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">—</span>
                        <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
             <?php else: ?>
            <tr>
                <td colspan="5">Aucune demande</td>
            </tr>
            <?php endif; ?>
         </tbody>
        </table>
