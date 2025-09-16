<?php
    $numeroPrimeiro = 6;
    $numeroSegundo = 40.0;
    $nomePessoa = "Duda Lopes";
    echo ("A variável número primeiro recebeu: $numeroPrimeiro ");
    echo nl2br ("\nA variável número segundo recebeu: $numeroSegundo \n");
    echo "A variável número segundo recebeu: " .number_format($numeroSegundo , 2 , ',');
    echo nl2br ("\nA variável nome pessoa: $nomePessoa")
?>