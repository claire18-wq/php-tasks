<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    echo "Bonjour les enfants";
    echo "<h1> IAGE m'enerve </h1>";
    echo '<h1> IAGE m_enerve </h1>';
    $a = 10;
    $b = 5;
    echo "a = $a et b = $b <br>";
    echo 'a = $a et b = $b <br>';
    echo 'a ='.$a. 'et b ='.$b.'<br>';
if ($a  < $b) {
    echo "$a est inferieur a $b";
    }elseif ($a > $b){
    echo "$a est superieur a $b";
        }else{
            echo "$a est egale a $b";
        }
      ?>
</body>
</html>