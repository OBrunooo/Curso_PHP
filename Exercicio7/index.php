<?php 
    // Exercício de array associativo juntamente com if/else

    $pessoa = [
            "nome" => "Leonardo",
            "idade" => 10,
            "peso" => 40,
            "cidade" => "Aimorés"
    ];

    if($pessoa["idade"] < 18) {
        echo ("O {$pessoa['nome']} é menor de idade");
    } else {
        echo ("O {$pessoa['nome']} é maior de idade");
    } 
?>