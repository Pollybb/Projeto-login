<?php 
    if(isset($_POST['submit'])){

            include_once('config.php');

        $nome= $_POST['nome'];
        $email= $_POST['email'];
        $telefone= $_POST['telefone'];
        $sexo= $_POST['sexo'];
        $data_nasc= $_POST['data_nasc'];
        $cidade= $_POST['cidade'];
        $estado= $_POST['estado'];
        $endereco= $_POST['endereco'];
        $senha=$_POST['senha'];

        $result= mysqli_query($conexao, "INSERT INTO usuarios(nome, email, telefone, 
        sexo, data_nasc, cidade, estado, endereco, senha) 
        VALUES ('$nome', '$email', '$telefone', '$sexo', '$data_nasc',
        '$cidade', '$estado', '$endereco', '$senha')");
        header('location: login.php');
    }
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="style/style.css">
</head>
<body>

    <div class="container">
        <form action="form.php" method="post">
            <fieldset>
                <legend><b>Formulario de inscrição</b></legend>
                <div class="container-box">
                    <input type="text" name="nome" class="input-space" id="nome" required>
                    <label for="nome" class="label-input">Nome</label>
                </div>

                <div class="container-box">
                    <input type="text" name="email" class="input-space" id="email" required>
                    <label for="email" class="label-input">Email</label>
                </div>

                <div class="container-box">
                    <input type="password" name="senha" class="input-space" id="senha" required>
                    <label for="senha" class="label-input">Senha</label>
                </div>

                <div class="container-box">
                    <input type="tel" name="telefone" class="input-space" id="telefone" required>
                    <label for="telefone" class="label-input">Telefone</label>
                </div>

                <p>Sexo:</p>

                    <ol>
                        <ul>
                            <input type="radio" name="sexo" value="feminino" class="input-space-radio" required>
                            <label for="femenino">Feminino</label>
                        </ul>
                        <ul>
                            <input type="radio" name="sexo" value="masculino" class="input-space-radio" required>
                            <label for="masculino">Masculino</label>
                        </ul>
                        <ul>
                            <input type="radio" name="sexo" value="outro" class="input-space-radio" required>
                            <label for="outro">Outros</label>
                        </ul>
                    </ol>
                    
                <div class="container-box-date">
                    <label for="nome" class="label-input-date">Data de nascimento</label>
                    <input type="date" name="data_nasc" class="input-space-date" id="data_nascimento" required>               
                </div>
                
                <div class="container-box">
                    <input type="text" name="cidade" class="input-space" id="cidade" required>
                    <label for="nome" class="label-input">Cidade</label>
                </div>

                <div class="container-box">
                    <input type="text" name="estado" class="input-space" id="estado" required>
                    <label for="text" class="label-input">Estado</label>
                </div>

                <div class="container-box">
                    <input type="text" name="endereco" class="input-space" id="endereco" required>
                    <label for="telefone" class="label-input">Endereço</label>
                </div>
                
                <div class="container-button">
                    <input type="submit" name="submit" id="submit">
                </div>
            </fieldset>
        </form>    
    </div>


</body>
</html>