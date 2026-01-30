<?php
function tableMultiplication($n) {
    // Vérification du paramètre
    if (!is_int($n) || $n <= 0) {
        return "Erreur de paramètre";
    }

    // Affichage de la table de multiplication
    for ($i = 1; $i <= 10; $i++) {
        echo $n . " x " . $i . " = " . ($n * $i) . "<br>";
    }
}

// Exemple d'appel
$resultat = tableMultiplication(8);

// Affichage du message d'erreur si nécessaire
if ($resultat === "Erreur de paramètre") {
    echo $resultat;
}
?>
