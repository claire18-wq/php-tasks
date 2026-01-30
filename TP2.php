<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP Form & Table</title>  
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<body>

<?php
// ====== GESTION DU FICHIER JSON ======
$fichier = "personnes.json";

// Lire les données existantes
if (file_exists($fichier)) {
    $tab_personnes = json_decode(file_get_contents($fichier), true);
    if (!$tab_personnes) {
        $tab_personnes = [];
    }
} else {
    $tab_personnes = [];
}

// Enregistrement d'une personne
if (isset($_POST['enreg'])) {
    $pers = [
        'prenom' => $_POST['prenom'],
        'nom' => $_POST['nom'],
        'adresse' => $_POST['adr'],
        'tel' => $_POST['tel']
    ];

    // Ajouter la personne au tableau
    $tab_personnes[] = $pers;

    // Sauvegarder dans le fichier JSON
    file_put_contents($fichier, json_encode($tab_personnes, JSON_PRETTY_PRINT));

    // Éviter la double soumission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<h1 class="text-center text-primary">TP Form & Table</h1>

<div class="container">
    <div class="row">

        <!-- FORMULAIRE -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">Ajout Personne</div>
                <div class="card-body">
                    <form method="post">
                        <div class="mb-2">
                            <label>Prénom</label>
                            <input class="form-control" type="text" name="prenom" required>
                        </div>
                        <div class="mb-2">
                            <label>Nom</label>
                            <input class="form-control" type="text" name="nom" required>
                        </div>
                        <div class="mb-2">
                            <label>Adresse</label>
                            <input class="form-control" type="text" name="adr" required>
                        </div>
                        <div class="mb-2">
                            <label>Téléphone</label>
                            <input class="form-control" type="text" name="tel" required>
                        </div>
                        <button class="btn btn-primary mt-2" name="enreg">Enregistrer</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- TABLEAU -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Liste des personnes</div>
                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>#</th>
                            <th>Prénom</th>
                            <th>Nom</th>
                            <th>Adresse</th>
                            <th>Téléphone</th>
                        </tr>

                        <?php if (count($tab_personnes) > 0): ?>
                            <?php foreach ($tab_personnes as $i => $p): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    //Htmlspecialchars C'est pour les caractéres spéciales 
                                    <td><?= htmlspecialchars($p['prenom']) ?></td>
                                    <td><?= htmlspecialchars($p['nom']) ?></td>
                                    <td><?= htmlspecialchars($p['adresse']) ?></td>
                                    <td><?= htmlspecialchars($p['tel']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">Aucune personne enregistrée</td>
                            </tr>
                        <?php endif; ?>

                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
