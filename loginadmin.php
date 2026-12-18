<?php
session_start();

if (isset($_SESSION['admin'])) {
    header('Location: dashbord.php');
    exit();
}

$error = '';
$login = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require 'db.php';

    $login = is_string($_POST['login-email'] ?? null) ? trim($_POST['login-email']) : '';
    $password = $_POST['password'] ?? null;

    if ($login !== '' && is_string($password) && $password !== '') {
        $stmt = $db->prepare('SELECT * FROM admin WHERE login = ? OR email = ?');
        $stmt->execute([$login, $login]);
        $admin = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($admin && hash_equals((string) $admin['password'], $password)) {
            session_regenerate_id(true);
            unset($admin['password']);
            $_SESSION = ['admin' => $admin];
            header('Location: dashbord.php');
            exit();
        }
    }

    $error = 'Identifiant ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion admin</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <main class="login-container">
        <div class="login-header">
            <h1>Connexion admin</h1>
        </div>

        <form method="post">
            <div class="form-group">
                <label for="login-email">Identifiant ou e-mail</label>
                <div class="input-wrapper">
                    <input id="login-email" name="login-email" type="text" autocomplete="username"
                           value="<?= htmlspecialchars($login, ENT_QUOTES, 'UTF-8') ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="input-wrapper">
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
            </div>

            <?php if ($error !== ''): ?>
                <p class="error-message" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>

            <button class="btn-submit" type="submit">Se connecter</button>
        </form>

        <p class="login-footer">Espace réservé aux administrateurs</p>
        <a class="login-home" href="index.php">Accueil</a>
    </main>
</body>
</html>
