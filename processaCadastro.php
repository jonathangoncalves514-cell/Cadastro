<?php

$nome = $_POST['nome1'];
$idade = $_POST['idade2'];
$profissao = $_POST['profi3'];
$salario = $_POST['sal4'];
$experiencia = $_POST['experiencia5'];

echo "Nome: ".$nome."<br>";
echo "Idade: ".$idade."<br>";
echo "Profissão: ".$profissao."<br>";
echo "Salário pretendido: R$ ".$salario."<br>";
echo "Experiência: ".$experiencia."<br>";

$texto1 = "Olá $nome, boa sorte! Você está participando da seleção para a vaga de $profissao. Sua experiência informada foi: $experiencia";

echo $texto1."<br>";

echo '<br><a href="cadastro.html.php">Voltar para o cadastro</a>';

?>