<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TP2 Form & Table</title>
    <link rel="stylesheet" href="css/bootstrap.css">
</head>
<?php
$personne_a_modifier = null;
$tab_personnes = [];
// Recuperation du contenu du fichier json. file_get_content : permet de recuperer le contenu d'un fichier donné
$content_file_personnes = file_get_contents("personnes.json");
// Transformation du code json en tableau associatif.
$tab_personnes = json_decode($content_file_personnes, true);
if (isset($_POST['enreg'])) {
    $pers = [
        'prenom' => $_POST['prenom'],
        'nom' => $_POST['nom'],
        'adresse' => $_POST['adr'],
        'tel' => $_POST['tel']
    ];
//condition pour la modification 
    if (isset($_GET['indiceM']) ) {
        $indice = $_GET['indiceM'];
        // modification de la personne
        $tab_personnes[$indice] = $pers;
    } else {
         // Ajouter la personne au tableau
        $tab_personnes[] = $pers;
    }
    // convertion du tableau associatif en format json.
    $new_json = json_encode($tab_personnes, JSON_PRETTY_PRINT);
    //Mettre le contennu dans le fichier json. 
    file_put_contents("personnes.json", $new_json);
    header('location:correctionTp2.php');
}
// pour la suppresssion 
if (isset($_GET['indice'])) {
    $indice = $_GET['indice'];
    array_splice($tab_personnes, $indice, 1);
    $new_json = json_encode($tab_personnes, JSON_PRETTY_PRINT);
    file_put_contents("personnes.json", $new_json);
    header('location:correctionTp2.php');
}
// pour la modification 
if (isset($_GET['indiceM'])){
    $indice = $_GET['indiceM'];
    $personne_a_modifier = $tab_personnes[$indice];
}
?>
<body>
    <h1 class="text-center text-primary">TP Form & Table</h1>
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <form method="post">
                        <div class="card-header bg-primary text-white">Ajout Personne</div>
                        <div class="card-body">
                            <div>
                                <label for="prenom">Prénom</label>
                                <input value="<?= $personne_a_modifier != null ? $personne_a_modifier['prenom'] : '' ?>" class="form-control" type="text" name="prenom" id="prenom">
                            </div>
                            <div>
                                <label for="nom">Nom</label>
                                <input value="<?= $personne_a_modifier != null ? $personne_a_modifier['nom'] : '' ?>" class="form-control" type="text" name="nom" id="nom">
                            </div>
                            <div>
                                <label for="adr">Adresse</label>
                                <input value="<?= $personne_a_modifier != null ? $personne_a_modifier['adresse'] : '' ?>" class="form-control" type="text" name="adr" id="adr">
                            </div>
                            <div>
                                <label for="tel">Téléphone</label>
                                <input value="<?= $personne_a_modifier != null ? $personne_a_modifier['tel'] : '' ?>" class="form-control" type="text" name="tel" id="tel">
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-primary" name="enreg">Enregistrer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">Liste des personnes</div>
                    <div class="card-body">
                        <table class="table table-bordered">
                            <tr>
                                <th>#</th>
                                <th>Prénom</th>
                                <th>Nom</th>
                                <th>Adresse</th>
                                <th>Téléphone</th>
                                <th>Action</th>
                            </tr>
                            <?php
                            foreach ($tab_personnes as $key => $pers) { ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td><?= $pers["prenom"] ?></td>
                                    <td><?= $pers["nom"] ?></td>
                                    <td><?= $pers["adresse"] ?></td>
                                    <td><?= $pers["tel"] ?></td>
                                    <td>
                                        <a  href="?indiceM=<?= $key ?>" class="btn btn-warning">Modifier</a>
                                        <a onclick="return confirm('Voullez-vous supprimer cette personne?')" href="?indice=<?= $key ?>" class="btn btn-danger">Supprimer</a>
                                    </td>



                                </tr>
                            <?php } ?>

                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

</body>

</html>