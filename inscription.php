<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';
$user = $_SESSION['user'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $courseId = filter_var($_POST['idCours'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($courseId === false) {
        $error = 'Choisissez un cours valide.';
    } else {
        try {
            $db->beginTransaction();
            $places = $db->prepare('SELECT places_restantes FROM Cours WHERE idCours = ? FOR UPDATE');
            $places->execute([$courseId]);
            $remaining = $places->fetchColumn();

            $check = $db->prepare('SELECT 1 FROM Inscription WHERE idEtudiant = ? AND idCours = ?');
            $check->execute([$user['idEtudiant'], $courseId]);

            if ($check->fetchColumn() !== false) {
                $error = 'Vous êtes déjà inscrit à ce cours.';
                $db->rollBack();
            } elseif ($remaining === false || (int) $remaining < 1) {
                $error = 'Plus de places disponibles pour ce cours.';
                $db->rollBack();
            } else {
                $insert = $db->prepare(
                    "INSERT INTO Inscription (idEtudiant, idCours, dateInscription, statut, paiement)
                     VALUES (?, ?, NOW(), 'en attente', 'non payé')"
                );
                $insert->execute([$user['idEtudiant'], $courseId]);

                $update = $db->prepare('UPDATE Cours SET places_restantes = places_restantes - 1 WHERE idCours = ?');
                $update->execute([$courseId]);

                $db->commit();
                $success = 'Inscription enregistrée avec succès.';
            }
        } catch (PDOException $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log($exception->getMessage());
            $error = 'Impossible d’enregistrer cette inscription.';
        }
    }
}

$cours = $db->query('SELECT * FROM Cours WHERE places_restantes > 0')->fetchAll();

$initiales = strtoupper(substr($user['nom'], 0, 1));
if (strpos($user['nom'], ' ') !== false) {
    $parts = explode(' ', $user['nom']);
    $initiales = strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
}
?>

<?php require 'header.php'; ?>
<link rel="stylesheet" href="ins.css">

<div class="page-wrapper">

    
    <div class="user-info">
        <div class="user-avatar"><?= htmlspecialchars($initiales, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
        <div class="user-info-title">Informations étudiant</div>

        <div class="info-row">
            <div class="info-icon">👤</div>
            <div>
                <div class="info-label">Nom complet</div>
                <div class="info-value"><?= htmlspecialchars($user['nom']) ?></div>
            </div>
        </div>

        <div class="info-row">
            <div class="info-icon">📅</div>
            <div>
                <div class="info-label">Date</div>
                <div class="info-value"><?= date('Y-m-d') ?></div>
            </div>
        </div>

        <div class="info-row">
            <div class="info-icon">🕐</div>
            <div>
                <div class="info-label">Statut</div>
                <div style="margin-top:3px;">
                    <span class="status-badge">
                        <span class="status-dot"></span>
                        En attente
                    </span>
                </div>
            </div>
        </div>
    </div>

   
    <div class="form-card">
        <h2>Inscription à un cours</h2>
        <p class="form-sub">Sélectionnez un cours disponible pour soumettre votre demande.</p>
        <div class="form-divider"></div>

        <form method="POST">
            <label class="form-label" for="idCours">Cours disponibles</label>
            <select name="idCours" id="idCours" required>
                <option value="">-- Choisir un cours --</option>
                <?php foreach ($cours as $c): ?>
                    <option value="<?= $c['idCours'] ?>">
                        <?= htmlspecialchars($c['langue']) ?> — <?= htmlspecialchars($c['niveau']) ?>
                        (<?= $c['places_restantes'] ?> place<?= $c['places_restantes'] > 1 ? 's' : '' ?>)
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">✓ &nbsp;Confirmer l'inscription</button>
        </form>

        <?php if (isset($error)): ?>
            <div class="msg msg-error">⚠ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (isset($success)): ?>
            <div class="msg msg-success">✓ <?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
    </div>

</div>
