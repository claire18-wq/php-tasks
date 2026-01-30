<?php
session_start();

if (!isset($_SESSION['taches'])) {
    $_SESSION['taches'] = [];
}

/* AJOUT / MODIFICATION */
if (isset($_POST['ajouter'])) {
    $tache = [
        'titre' => $_POST['titre'],
        'description' => $_POST['description'],
        'statut' => $_POST['statut']
    ];

    if ($_POST['index'] === "") {
        $_SESSION['taches'][] = $tache;
    } else {
        $_SESSION['taches'][$_POST['index']] = $tache;
    }
}

/* SUPPRESSION */
if (isset($_GET['supprimer'])) {
    unset($_SESSION['taches'][$_GET['supprimer']]);
}

/* MODIFICATION */
$tache_edit = null;
if (isset($_GET['modifier'])) {
    $tache_edit = $_SESSION['taches'][$_GET['modifier']];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Tâches</title>
    <link href="css/bootstrap.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <h2 class="text-center mb-4">Gestion des Tâches</h2>

    <div class="card mb-4 col-md-8">
        <div class="card-header bg-primary text-white">
            Ajouter une tâche
        </div>

        <div class="card-body">
            <form method="post">
                <input type="hidden" name="index"
                       value="<?= isset($_GET['modifier']) ? $_GET['modifier'] : '' ?>">

                <div class="mb-3">
                    <label>Titre</label>
                    <input type="text" name="titre" class="form-control" required
                           value="<?= $tache_edit['titre'] ?? '' ?>">
                </div>

                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" required><?= $tache_edit['description'] ?? '' ?></textarea>
                </div>

                <div class="mb-3">
                    <label>Statut</label>
                    <select name="statut" class="form-select">
                        <option value="En cours"
                            <?= (isset($tache_edit) && $tache_edit['statut']=="En cours") ? "selected" : "" ?>>
                            En cours
                        </option>
                        <option value="Terminé"
                            <?= (isset($tache_edit) && $tache_edit['statut']=="Terminé") ? "selected" : "" ?>>
                            Terminé
                        </option>
                    </select>
                </div>

                <button type="submit" name="ajouter" class="btn btn-success">
                    Ajouter la tâche
                </button>
            </form>
        </div>
    </div>

    <h4>Liste des tâches</h4>

    <div class="row">
        <?php foreach ($_SESSION['taches'] as $i => $t): ?>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5><?= $t['titre'] ?></h5>
                        <p><?= $t['description'] ?></p>

                        <span class="badge 
                        <?= $t['statut']=="En cours" ? "bg-warning text-dark" : "bg-success" ?>">
                            <?= $t['statut'] ?>
                        </span>

                        <hr>

                        <a href="?modifier=<?= $i ?>" class="btn btn-primary btn-sm">
                            Modifier
                        </a>

                        <a href="?supprimer=<?= $i ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Voulez-vous vraiment supprimer cette tâche ?');">
                            Supprimer
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

</div>

</body>
</html>
