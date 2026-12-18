<?php
session_start();

if (!isset($_SESSION['admin'])) {
    header('Location: loginadmin.php');
    exit();
}

require 'db.php';

function escapeCourseText($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function isCourseDate(string $value): bool
{
    if (!preg_match('/\A([1-9][0-9]{3})-([0-9]{2})-([0-9]{2})\z/', $value, $parts)) {
        return false;
    }
    return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$error = '';
$success = $_SESSION['cours_success'] ?? '';
unset($_SESSION['cours_success']);
$course = [
    'langue' => '',
    'niveau' => '',
    'prix' => '',
    'dateDebut' => '',
    'dateFin' => '',
    'places_total' => '',
];
$editId = null;
$idOptions = ['options' => ['min_range' => 1]];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? null;
    $action = $_POST['action'] ?? '';
    $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, $idOptions);

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Votre session a expiré. Rechargez la page et réessayez.';
    } elseif (($action === 'update' || $action === 'delete') && $id === false) {
        $error = 'Cours invalide.';
    } elseif ($action === 'delete') {
        try {
            $stmt = $db->prepare(
                'DELETE FROM Cours WHERE idCours = ?
                 AND NOT EXISTS (SELECT 1 FROM Inscription WHERE idCours = Cours.idCours)'
            );
            $stmt->execute([$id]);

            if ($stmt->rowCount() === 1) {
                $_SESSION['cours_success'] = 'Cours supprimé.';
                header('Location: coursAdmin.php');
                exit();
            }
            $error = 'Le cours est introuvable ou possède des inscriptions.';
        } catch (PDOException $exception) {
            $error = $exception->getCode() === '23000'
                ? 'Ce cours possède des inscriptions et ne peut pas être supprimé.'
                : 'Impossible de supprimer ce cours.';
        }
    } elseif ($action === 'create' || $action === 'update') {
        $editId = $action === 'update' ? $id : null;
        foreach (array_keys($course) as $field) {
            $course[$field] = is_string($_POST[$field] ?? null) ? trim($_POST[$field]) : '';
        }

        $price = str_replace(',', '.', $course['prix']);
        $capacity = filter_var(
            $course['places_total'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1, 'max_range' => 2147483647]]
        );

        if (!preg_match('/\A.{1,100}\z/u', $course['langue']) || !preg_match('/\A.{1,30}\z/u', $course['niveau'])) {
            $error = 'Saisissez une langue et un niveau valides.';
        } elseif (!preg_match('/\A[0-9]{1,8}(?:\.[0-9]{1,2})?\z/', $price)) {
            $error = 'Saisissez un prix positif ou nul, avec deux décimales au maximum.';
        } elseif (!isCourseDate($course['dateDebut']) || !isCourseDate($course['dateFin']) || $course['dateFin'] < $course['dateDebut']) {
            $error = 'Choisissez des dates valides. La fin doit être le même jour ou après le début.';
        } elseif ($capacity === false) {
            $error = 'Saisissez un nombre de places valide, supérieur à zéro.';
        } else {
            $values = [$course['langue'], $course['niveau'], $price, $course['dateDebut'], $course['dateFin'], $capacity];
            try {
                if ($editId === null) {
                    $stmt = $db->prepare(
                        'INSERT INTO Cours (langue, niveau, prix, dateDebut, dateFin, places_total, places_restantes)
                         VALUES (?, ?, ?, ?, ?, ?, ?)'
                    );
                    $stmt->execute([...$values, $capacity]);
                } else {
                    $db->beginTransaction();
                    $stmt = $db->prepare('SELECT places_total, places_restantes FROM Cours WHERE idCours = ? FOR UPDATE');
                    $stmt->execute([$editId]);
                    $current = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($current === false) {
                        $error = 'Cours introuvable.';
                    } else {
                        $reserved = (int) $current['places_total'] - (int) $current['places_restantes'];
                        if ($capacity < $reserved) {
                            $error = 'Le total doit couvrir les ' . $reserved . ' places déjà réservées.';
                        } else {
                            $stmt = $db->prepare(
                                'UPDATE Cours SET langue = ?, niveau = ?, prix = ?, dateDebut = ?, dateFin = ?,
                                                  places_total = ?, places_restantes = ?
                                 WHERE idCours = ?'
                            );
                            $stmt->execute([...$values, $capacity - $reserved, $editId]);
                        }
                    }

                    if ($error === '') {
                        $db->commit();
                    } else {
                        $db->rollBack();
                    }
                }

                if ($error === '') {
                    $_SESSION['cours_success'] = $editId === null ? 'Cours ajouté.' : 'Cours modifié.';
                    header('Location: coursAdmin.php');
                    exit();
                }
            } catch (PDOException $exception) {
                if ($db->inTransaction()) {
                    $db->rollBack();
                }
                $error = 'Impossible d’enregistrer ce cours.';
            }
        }
    } else {
        $error = 'Action non reconnue.';
    }
} elseif (isset($_GET['edit'])) {
    $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, $idOptions);
    if ($id === false) {
        $error = 'Cours invalide.';
    } else {
        $stmt = $db->prepare('SELECT langue, niveau, prix, dateDebut, dateFin, places_total FROM Cours WHERE idCours = ?');
        $stmt->execute([$id]);
        $record = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($record === false) {
            $error = 'Cours introuvable.';
        } else {
            $course = $record;
            $editId = $id;
        }
    }
}

$courses = $db->query(
    'SELECT idCours, langue, niveau, prix, dateDebut, dateFin, places_total, places_restantes
     FROM Cours ORDER BY dateDebut DESC, idCours DESC'
)->fetchAll(PDO::FETCH_ASSOC);
$csrfToken = escapeCourseText($_SESSION['csrf_token']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des cours</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <?php include 'headerAdmin.php'; ?>

    <main class="container py-4">
        <h1 class="h2 mb-4">Gestion des cours</h1>

        <?php if ($success !== ''): ?>
            <p class="alert alert-success" role="status"><?= escapeCourseText($success) ?></p>
        <?php endif; ?>
        <?php if ($error !== ''): ?>
            <p class="alert alert-danger" role="alert"><?= escapeCourseText($error) ?></p>
        <?php endif; ?>

        <section class="card mb-4">
            <h2 class="card-header h5"><?= $editId === null ? 'Ajouter un cours' : 'Modifier un cours' ?></h2>
            <div class="card-body">
                <form action="coursAdmin.php" method="post" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                    <input type="hidden" name="action" value="<?= $editId === null ? 'create' : 'update' ?>">
                    <?php if ($editId !== null): ?>
                        <input type="hidden" name="id" value="<?= $editId ?>">
                    <?php endif; ?>

                    <div class="col-md-6">
                        <label for="langue" class="form-label">Langue</label>
                        <input id="langue" name="langue" class="form-control" maxlength="100" required
                               value="<?= escapeCourseText($course['langue']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="niveau" class="form-label">Niveau</label>
                        <input id="niveau" name="niveau" class="form-control" maxlength="30" required
                               value="<?= escapeCourseText($course['niveau']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="prix" class="form-label">Prix</label>
                        <input id="prix" name="prix" type="number" min="0" max="99999999.99" step="0.01"
                               class="form-control" required value="<?= escapeCourseText($course['prix']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="places_total" class="form-label">Places totales</label>
                        <input id="places_total" name="places_total" type="number" min="1" max="2147483647"
                               class="form-control" required value="<?= escapeCourseText($course['places_total']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="dateDebut" class="form-label">Date de début</label>
                        <input id="dateDebut" name="dateDebut" type="date" class="form-control" required
                               value="<?= escapeCourseText($course['dateDebut']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="dateFin" class="form-label">Date de fin</label>
                        <input id="dateFin" name="dateFin" type="date" class="form-control" required
                               value="<?= escapeCourseText($course['dateFin']) ?>">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">
                            <?= $editId === null ? 'Ajouter' : 'Enregistrer les modifications' ?>
                        </button>
                        <?php if ($editId !== null): ?>
                            <a class="btn btn-outline-secondary" href="coursAdmin.php">Annuler</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </section>

        <section class="card">
            <h2 class="card-header h5">Liste des cours</h2>
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th scope="col">Langue</th>
                            <th scope="col">Niveau</th>
                            <th scope="col">Prix</th>
                            <th scope="col">Début</th>
                            <th scope="col">Fin</th>
                            <th scope="col">Places restantes / total</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($courses as $row): ?>
                            <tr>
                                <td><?= escapeCourseText($row['langue']) ?></td>
                                <td><?= escapeCourseText($row['niveau']) ?></td>
                                <td><?= escapeCourseText($row['prix']) ?></td>
                                <td><?= escapeCourseText($row['dateDebut']) ?></td>
                                <td><?= escapeCourseText($row['dateFin']) ?></td>
                                <td><?= (int) $row['places_restantes'] ?> / <?= (int) $row['places_total'] ?></td>
                                <td class="text-nowrap">
                                    <a class="btn btn-sm btn-outline-primary" href="coursAdmin.php?edit=<?= (int) $row['idCours'] ?>">Modifier</a>
                                    <form action="coursAdmin.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Supprimer ce cours ?');">
                                        <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?= (int) $row['idCours'] ?>">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$courses): ?>
                            <tr><td colspan="7" class="text-center py-4">Aucun cours enregistré.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
