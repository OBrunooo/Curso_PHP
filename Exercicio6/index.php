<?php 
    // Exercício sobre arrays associativos

    $carro = [
        "marca" => "Chevrolet",
        "modelo" => "Chevette",
        "cor" => "Branco",
        "placa" => "AABB-123"
    ];

    print_r($carro);
    echo "<br>";
    echo($carro["cor"] . "<br>");
    echo($carro["placa"] . "<br>");

?>