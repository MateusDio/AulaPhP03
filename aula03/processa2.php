<link rel="stylesheet" href="estilo.css">

<?php 

$nome1 = $_GET['nome1'] ?? "";
$email1 = $_GET['email1'] ?? "";
$mensagem1 = $_GET["mensagem1"] ??"";

if ($nome1 == "" || $email1 == "" || $mensagem1 == "") {
    echo 'Por favor, preencha todos os campos <br><br>';
    echo '<button type="button" onclick="window.location.href=\'index.php\'">Voltar</button>';
    exit;
} else {
    echo "Formulário de contato enviado com sucesso <br><br>";
    echo "Nome: $nome1 <br>";
    echo "Email: $email1 <br>";
    echo "Mensagem: $mensagem1 <br>";
}



?>




<br><br>
<button type="button" onclick="window.location.href='index.php'">Voltar</button>