<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo.css">
    <title>Formulário</title>
</head>

<body>
    <div class="container1">



        <form action="processa.php" method="POST">

            <label>Nome:</label>
            <input type="text" name="nome"> <br>
            <br>
            <label>Idade:</label>
            <input type="number" name="idade"> <br>
            <br>
            <label>Email:</label>
            <input type="email" name="email"> <br>
            <br>
            <label>Número 1:</label>
            <input type="number" name="n1"> <br>
            <br>
            <label>Número 2:</label>
            <input type="number" name="n2"> <br>
            <br>

            <select name="operacoes" id="operacoes">
                <option value="soma">Soma</option>
                <option value="subtracao">Subtração</option>
                <option value="multiplicacao">Multiplicação</option>
                <option value="divisao">Divisão</option>
            </select> <br>
            <br>


            <select name="cidade" id="cidade">
                <option value="Sapucaia">Sapucaia</option>
                <option value="Esteio">Esteio</option>
                <option value="São Leopoldo">São Leopoldo</option>
                <option value="Porto Alegre">Porto Alegre</option>
            </select> <br>
            <br>

            <input type="radio" name="gen" value="masculino"> Masculino
            <input type="radio" name="gen" value="feminino"> Feminino
            <input type="radio" name="gen" value="outro"> Outro <br>
            <br>

            <input type="checkbox" name="linguagens[]" value="php"> PHP
            <input type="checkbox" name="linguagens[]" value="java"> Java
            <input type="checkbox" name="linguagens[]" value="html"> HTML
            <input type="checkbox" name="linguagens[]" value="css"> CSS
            <input type="checkbox" name="linguagens[]" value="javascript"> JavaScript <br>
            <br>

            <button type="submit">Enviar</button> <br>
            <br>



        </form>

        </div>

        <div class="container2">
        <form action="processa2.php">
            <label>Nome:</label>
            <input type="text" name="nome1"> <br>
            <br>
    
            <label>Email:</label>
            <input type="email" name="email1"> <br>
            <br>
            
            <Label>Mensagem:</Label>
            <textarea name="mensagem1"></textarea> <br>
            <br>

            <button type="submit">Enviar</button> <br>
        </form>
        </div>

    

</body>

</html>