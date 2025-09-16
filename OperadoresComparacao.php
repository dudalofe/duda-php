<?php
     $verdadeiro = TRUE;
     $falso = FALSE;
     //echo("O valor da variavel Verdadeiro é: $verdadeiro");
     //echo nl2br("\nO valor da variavel Falso é: $falso"."\n");
     
     echo("O valor da variavel Verdadeiro é: ");
     var_dump($verdadeiro);
     echo nl2br("\n");
     echo("O valor da variavel Falso é: ");
     var_dump ($falso);
     echo nl2br("\n\n");
     $nome1 = "Paulo";
     $nome2 = "paulo";
     $nome3 = "Paulo";
     $numero1 = 10;
     $numero2 = 5;
     $numero3 = "10";
     $numero4 = 5;
     //Trabalhando Operadores de Comparação Igual
     echo("$nome1 == $nome2 : ");
     var_dump($nome1 == $nome2);
     echo nl2br("\n");
     echo("$nome1 == $nome3 : ");
     var_dump($nome1 == $nome3);
     //Trabalhando Operadores de Comparação Diferente
     echo nl2br("\n\n$nome1 != $nome2 : ");
     var_dump($nome1 != $nome2);
     echo nl2br("\n");
     echo("$nome1 != $nome3 : ");
     var_dump($nome1 != $nome3);
     //Trabalhando Operadores de Comparação Menor Que
     echo nl2br("\n\n$numero1 < $numero2 : ");
     var_dump($numero1 < $numero2);
     echo nl2br("\n");
     echo("$numero2 < $numero1 : ");
     var_dump($numero2 < $numero1);
     //Trabalhando Operadores de Comparação Maior ou Igual
     echo nl2br("\n\n$numero1 >= $numero2 : ");
     var_dump($numero1 >= $numero2);
     echo nl2br("\n");
     echo("$numero2 >= $numero4 : ");
     var_dump($numero2 >= $numero4);
     //Trabalhando Operadores de Comparação Idêntico e Não Idêntico
     echo nl2br("\n\n$numero1 === $numero3 : ");
     var_dump($numero1 === $numero3);
     echo nl2br("\n");
     echo("$numero2 !== $numero4 : ");
     var_dump($numero2 !== $numero4);


?>