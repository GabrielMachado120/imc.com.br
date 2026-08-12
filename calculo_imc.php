<?php 
    // variaveis
    $nome = $_POST['nome'] ?? "";
    $idade = $_POST['idade'] ?? "";
    $altura = $_POST['altura'] ?? "";
    $peso = $_POST['peso'] ?? "";
    // calculo IMC
    $imc = $peso / ($altura * $altura);
    // mostrar a resposta
    echo("Olá $nome, você está com $idade anos e o resultado do seu IMC é: $imc");
    // classificar o IMC
    if ($imc < 18.5) {
        echo "Você está abaixo do peso";
    }
    else if ($imc <= 24.9) {
        echo "Você está com o peso normal";
    }
    else if ($imc <= 29.9) {
        echo "Você está com excesso de peso";
    }
    else if ($imc <= 34.9) {
        echo "Você tem Obesidade grau I";
    }
    else if ($imc <= 39.9) {
        echo "Você tem Obesidade grau II";
    }
    else {
        echo "Você tem Obesidade grau III";
    }
?>