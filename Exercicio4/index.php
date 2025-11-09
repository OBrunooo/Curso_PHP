<?php 
    // Exercício Float

    $numero1 = 10.5;
    $numero2 = 20.0;
    $numero3 = 50.250;

    echo $numero1;
    echo "<br>";
    echo $numero2;
    echo "<br>";

    if(is_float($numero3)) {
        echo "O número $numero3 é do tipo float";
    }
?>