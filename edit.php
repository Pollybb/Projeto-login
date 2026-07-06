<?php 
    if(!empty($_GET['id'])){

            include_once('config.php');

            $id=$_GET['id'];
            $sqlSelect="SELECT * FROM usuarios WHERE idusuarios=$id";

            $result= $conexao->query($sqlSelect);

        if($result->num_rows>0){

            while($user_data= mysqli_fetch_assoc($result))
            {
                $nome= $user_data['nome'];
                $email= $user_data['email'];
                $telefone= $user_data['telefone'];
                $sexo = $user_data['sexo'];
                $data_nasc= $user_data['data_nasc'];
                $cidade= $user_data['cidade'];
                $estado= $user_data['estado'];
                $endereco= $user_data['endereco'];
                $senha=$user_data['senha'];
            }
            
        }
        else{
            header('Location:sistema.php');
        }
    }
    else{
            header('Location:sistema.php');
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
    <div class="cabecalho">   
            <a href="sistema.php" class="voltar">Voltar</a>         
    </div>

    <div class="container">
        <form action="saveEdit.php" method="post">
            <fieldset>
                <legend><b>Formulario de inscrição</b></legend>
                <div class="container-box">
                    <input type="text" name="nome" class="input-space" value="<?php echo $nome ?>" id="nome"  required>
                    <label for="nome" class="label-input">Nome</label>
                </div>

                <div class="container-box">
                    <input type="text" name="email" class="input-space" value="<?php echo $email ?>" id="email" required>
                    <label for="email" class="label-input">Email</label>
                </div>

                <div class="container-box">
                    <input type="text" name="senha" class="input-space" value="<?php echo $senha ?>" id="senha" required>
                    <label for="senha" class="label-input">Senha</label>
                </div>

                <div class="container-box">
                    <input type="tel" name="telefone" class="input-space" value="<?php echo $telefone ?>" id="telefone" required>
                    <label for="telefone" class="label-input">Telefone</label>
                </div>

                <p>Sexo:</p>

                    <ol>
                        <ul>
                            <input type="radio" name="sexo" value="feminino" class="input-space-radio" <?php echo ($sexo == 'feminino') ? 'checked' : '' ?> required>
                            <label for="femenino">Feminino</label>
                        </ul>
                        <ul>
                            <input type="radio" name="sexo" value="masculino" class="input-space-radio" <?php echo ($sexo == 'masculino') ? 'checked' : '' ?> required>
                            <label for="masculino">Masculino</label>
                        </ul>
                        <ul>
                            <input type="radio" name="sexo" value="outro" class="input-space-radio" <?php echo ($sexo == 'outro') ? 'checked' : ''  ?> required>
                            <label for="outros">Outros</label>
                        </ul>
                    </ol>
                    
                <div class="container-box-date">
                    <label for="nome" class="label-input-date">Data de nascimento</label>
                    <input type="date" name="data_nasc" class="input-space-date" value="<?php echo $data_nasc ?>" id="data_nascimento" required>               
                </div>
                
                <div class="container-box">
                    <input type="text" name="cidade" class="input-space" value="<?php echo $cidade ?>" id="cidade" required>
                    <label for="nome" class="label-input">Cidade</label>
                </div>

                <div class="container-box">
                    <input type="text" name="estado" class="input-space" value="<?php echo $estado ?>" id="estado" required>
                    <label for="text" class="label-input">Estado</label>
                </div>

                <div class="container-box">
                    <input type="text" name="endereco" class="input-space"  value="<?php echo $endereco ?>" id="endereco" required>
                    <label for="telefone" class="label-input">Endereço</label>
                </div>

                <input type="hidden" name="id" value="<?php echo $id ?>">
                
                <div class="container-button">
                    <input type="submit" name="update" id="update">
                </div>
            </fieldset>
        </form>    
    </div>

        
</body>
</html>