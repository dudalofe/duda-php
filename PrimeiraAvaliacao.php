<?php
   $primeironome = "Fernanda Ferreira";
   $segundonome = "Maria Luiza Moura";
   $primeironumero = 16;
   $segundonumero = 125.55;
   $terceironumero = 2;
   $quartonumero = 4;
   $verdadeiro = true;
   $falso = false;
   echo("Primeira Avaliação LTPII - PHP: Questão 2 - Desenvolva a atividade a seguir:");
   echo nl2br("\n\nPrimeiro Nome: $primeironome"."\n");
   echo("Segundo Nome: $segundonome");
   echo nl2br("\n\nPrimeiro Número: $primeironumero"."\n");
   echo("Segundo Número: $segundonumero");
   echo nl2br("\nTerceiro Número: $terceironumero"."\n");
   echo("Quarto Número: $quartonumero");

   echo nl2br("\n\nPrimeiro Número >= Segundo Número = ");
   var_dump($falso);
   echo nl2br("\nSegundo Número != Primeiro Número = ");
   var_dump($verdadeiro);
   echo nl2br("\nA raiz quadrada do Primeiro Número ($primeironumero) = ".sqrt($primeironumero)."\n");
   echo("O Primeiro Número ($primeironumero) elevado ao Terceiro Número ($terceironumero) = ".pow($primeironumero,$terceironumero));
   echo nl2br("\nArredondando o Segundo Número ($segundonumero) = ".floor($segundonumero)."\n");
   echo("O Primeiro Nome: $primeironome possui ".strlen($primeironome)." caracteres");
   echo nl2br("\nO Segundo Nome: $segundonome com todos os caracteres em Maiúsculo = ".strtoupper($segundonome)."\n");
   echo("Primeiro Nome == Segundo Nome = ");
   var_dump($falso);
   echo nl2br("\nO Primeiro Número ($primeironumero) multiplicado pelo Terceiro Número ($terceironumero) = ".$primeironumero *= $terceironumero);
   echo nl2br("\nO resto da Divisão de ($primeironumero) pelo Quarto Número ($quartonumero) = ".$primeironumero%$quartonumero)
?>