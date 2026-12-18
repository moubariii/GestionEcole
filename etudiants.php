<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: loginadmin.php');
    exit();
}

require 'db.php';
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = $_SESSION['etudiants_success'] ?? '';
unset($_SESSION['etudiants_success']);
$student = [
    'idEtudiant' => '',
    'nom' => '',
    'cin' => '',
    'email' => '',
    'tel' => '',
    'login' => '',
];
$isEditing = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (
        !isset($_POST['csrf_token'])
        || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        $error = 'Votre session a expiré. Rechargez la page et réessayez.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'delete') {
            $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($id === false) {
                $error = 'Étudiant invalide.';
            } else {
                try {
                    $stmt = $db->prepare('DELETE FROM Etudiant WHERE idEtudiant = ?');
                    $stmt->execute([$id]);
                    $_SESSION['etudiants_success'] = $stmt->rowCount()
                        ? 'Étudiant supprimé.'
                        : 'Aucun étudiant trouvé.';
                    header('Location: etudiants.php');
                    exit();
                } catch (PDOException $exception) {
                    $error = 'Suppression impossible : cet étudiant peut avoir des inscriptions associées.';
                }
            }
        } elseif ($action === 'create' || $action === 'update') {
            $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            $student = [
                'idEtudiant' => $action === 'update' && $id !== false ? $id : '',
                'nom' => trim($_POST['nom'] ?? ''),
                'cin' => trim($_POST['cin'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'tel' => trim($_POST['tel'] ?? ''),
                'login' => trim($_POST['login'] ?? ''),
            ];
            $password = $_POST['password'] ?? '';
            $isEditing = $action === 'update';

            if ($isEditing && $id === false) {
                $error = 'Étudiant invalide.';
            } elseif (
                $student['nom'] === ''
                || $student['cin'] === ''
                || $student['email'] === ''
                || $student['tel'] === ''
                || $student['login'] === ''
                || (!$isEditing && $password === '')
            ) {
                $error = 'Veuillez remplir tous les champs obligatoires.';
            } elseif (!filter_var($student['email'], FILTER_VALIDATE_EMAIL)) {
                $error = 'Veuillez saisir une adresse e-mail valide.';
            } else {
                $duplicate = $db->prepare(
                    'SELECT COUNT(*) FROM Etudiant
                     WHERE (login = ? OR email = ? OR cin = ?)
                     AND idEtudiant <> ?'
                );
                $duplicate->execute([
                    $student['login'],
                    $student['email'],
                    $student['cin'],
                    $isEditing ? $id : 0,
                ]);

                if ((int) $duplicate->fetchColumn() > 0) {
                    $error = 'Ce login, cette adresse e-mail ou ce CIN est déjà utilisé.';
                } else {
                    try {
                        if ($isEditing) {
                            if ($password !== '') {
                                $stmt = $db->prepare(
                                    'UPDATE Etudiant
                                     SET nom = ?, cin = ?, email = ?, tel = ?, login = ?, password = ?
                                     WHERE idEtudiant = ?'
                                );
                                $stmt->execute([
                                    $student['nom'],
                                    $student['cin'],
                                    $student['email'],
                                    $student['tel'],
                                    $student['login'],
                                    $password,
                                    $id,
                                ]);
                            } else {
                                $stmt = $db->prepare(
                                    'UPDATE Etudiant
                                     SET nom = ?, cin = ?, email = ?, tel = ?, login = ?
                                     WHERE idEtudiant = ?'
                                );
                                $stmt->execute([
                                    $student['nom'],
                                    $student['cin'],
                                    $student['email'],
                                    $student['tel'],
                                    $student['login'],
                                    $id,
                                ]);
                            }
                            $_SESSION['etudiants_success'] = 'Étudiant modifié.';
                        } else {
                            $stmt = $db->prepare(
                                'INSERT INTO Etudiant (nom, cin, email, tel, login, password)
                                 VALUES (?, ?, ?, ?, ?, ?)'
                            );
                            $stmt->execute([
                                $student['nom'],
                                $student['cin'],
                                $student['email'],
                                $student['tel'],
                                $student['login'],
                                $password,
                            ]);
                            $_SESSION['etudiants_success'] = 'Étudiant ajouté.';
                        }

                        header('Location: etudiants.php');
                        exit();
                    } catch (PDOException $exception) {
                        $error = 'Impossible d’enregistrer cet étudiant. Vérifiez les données saisies.';
                    }
                }
            }
        } else {
            $error = 'Action non reconnue.';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' && isset($_GET['edit'])) {
    $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if ($id === false) {
        $error = 'Étudiant invalide.';
    } else {
        $stmt = $db->prepare(
            'SELECT idEtudiant, nom, cin, email, tel, login FROM Etudiant WHERE idEtudiant = ?'
        );
        $stmt->execute([$id]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($record) {
            $student = $record;
            $isEditing = true;
        } else {
            $error = 'Étudiant introuvable.';
        }
    }
}

$stmt = $db->query(
    'SELECT idEtudiant, nom, cin, email, tel, login FROM Etudiant ORDER BY nom, idEtudiant'
);
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des étudiants</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'headerAdmin.php'; ?>

    <main class="container py-4">
        <h1 class="h2 mb-4">Gestion des étudiants</h1>

        <?php if ($success !== ''): ?>
            <div class="alert alert-success"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <section class="card mb-4">
            <div class="card-header">
                <?= $isEditing ? 'Modifier un étudiant' : 'Ajouter un étudiant' ?>
            </div>
            <div class="card-body">
                <form method="post" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="<?= $isEditing ? 'update' : 'create' ?>">
                    <?php if ($isEditing): ?>
                        <input type="hidden" name="id" value="<?= (int) $student['idEtudiant'] ?>">
                    <?php endif; ?>

                    <div class="col-md-6">
                        <label for="nom" class="form-label">Nom complet</label>
                        <input id="nom" name="nom" class="form-control" required value="<?= htmlspecialchars($student['nom'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="cin" class="form-label">CIN</label>
                        <input id="cin" name="cin" class="form-control" required value="<?= htmlspecialchars($student['cin'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">E-mail</label>
                        <input id="email" name="email" type="email" class="form-control" required value="<?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="tel" class="form-label">Téléphone</label>
                        <input id="tel" name="tel" type="tel" class="form-control" required value="<?= htmlspecialchars($student['tel'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="login" class="form-label">Login</label>
                        <input id="login" name="login" class="form-control" required value="<?= htmlspecialchars($student['login'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">
                            Mot de passe <?= $isEditing ? '(laisser vide pour ne pas le modifier)' : '' ?>
                        </label>
                        <input id="password" name="password" type="password" class="form-control" <?= $isEditing ? '' : 'required' ?>>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">
                            <?= $isEditing ? 'Enregistrer les modifications' : 'Ajouter' ?>
                        </button>
                        <?php if ($isEditing): ?>
                            <a class="btn btn-outline-secondary" href="etudiants.php">Annuler</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </section>

        <section class="card">
            <div class="card-header">Liste des étudiants</div>
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>CIN</th>
                            <th>E-mail</th>
                            <th>Téléphone</th>
                            <th>Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($students): ?>
                            <?php foreach ($students as $row): ?>
                                <tr>
                                    <td><?= htmlspecialchars($row['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['cin'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['tel'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($row['login'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-nowrap">
                                        <a class="btn btn-sm btn-outline-primary" href="etudiants.php?edit=<?= (int) $row['idEtudiant'] ?>">Modifier</a>
                                        <form method="post" class="d-inline" onsubmit="return confirm('Supprimer cet étudiant ?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $row['idEtudiant'] ?>">
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6" class="text-center py-4">Aucun étudiant enregistré.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
