<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exo Fn</title>
</head>

<body>
    <form method="post">
        <div>
            <label for="">Entrez un nombre</label>
            <input type="text" name="val">
            <button type="submit" name="btnAffiche">Afficher table</button>
            <!-- <button type="submit" name="btn">Afficher</button> -->
        </div>
    </form>
    <?php
    // Variables superglobale $_POST, $_GET, $_SESSION, $_COOKIE, etc (tableaux associatifs)
    //$_POST recupére les données du formulaire avec method="post"
    if (isset($_POST['btnAffiche'])) { // isset verifie l'existence d'une variable
        $nombre = $_POST['val'];
        // Appel de la fonction
        tableMult($nombre);
    }

    function tableMult($nb)
    {
        if ($nb > 0) {
            echo "<div>Table Multiplication de $nb</div>";
            for ($i = 1; $i <= 10; $i++) {
                echo "$nb x $i = " . $nb * $i . "<br>";
            }
        }
    }

    // tableMult(7);
    ?>
</body>
</html>