<link rel="stylesheet" href="estilo.css">

<?php

$nome = $_POST['nome'] ?? "";
$idade = $_POST['idade'] ?? "";
$email = $_POST['email'] ?? "";
$n1 = $_POST['n1'] ?? 0;
$n2 = $_POST['n2'] ?? 0;
$opcao = $_POST['operacoes'] ?? "";
$radio = $_POST["gen"] ?? "";
$cidade = $_POST['cidade'] ?? "";
$checkbox = $_POST['linguagens'] ?? [];

if ($nome == "" || $idade == "" || $email == "" || $radio == "" || $cidade == "" || empty($checkbox)) {

    echo 'Por favor, preencha todos os campos e selecione pelo menos uma linguagem <br><br>';
    echo '<button type="button" onclick="window.location.href=\'index.php\'">Voltar</button>';
    exit;

}

echo "Cadastro realizado com sucesso <br><br>";

echo "Nome: $nome <br>";
echo "Email: $email <br>";
echo "Idade: $idade <br>";
echo "Sexo: $radio <br>";
echo "Cidade: $cidade <br><br>";

echo "Linguagens favoritas:<br>";

foreach ($checkbox as $ling) {
    echo $ling . "<br>";
}

echo "<br>";

$soma = $n1 + $n2;
$subtracao = $n1 - $n2;
$multiplicacao = $n1 * $n2;
$divisao = ($n2 != 0) ? $n1 / $n2 : 0;

if ($opcao == "soma") {
    $resultado = $soma;
    $tipo = "soma";
} elseif ($opcao == "subtracao") {
    $resultado = $subtracao;
    $tipo = "subtração";
} elseif ($opcao == "multiplicacao") {
    $resultado = $multiplicacao;
    $tipo = "multiplicação";
} else {
    $resultado = $divisao;
    $tipo = "divisão";
}

echo "O resultado da $tipo é: $resultado <br>";

if ($resultado % 2 == 0) {
    echo "O resultado é par";
} else {
    echo "O resultado é ímpar";
}

?>





<br><br>
<button type="button" onclick="window.location.href='index.php'">Voltar</button>