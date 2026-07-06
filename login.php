<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="style/styleslogin.css">
</head>
<body>

    <div class="container">

        
        <form action="testelogin.php" method="post">    
            <h2>Login</h2>
                <div class="container-box">
                    <label for="email" class="label-input">Email </label>
                    <input type="text" name="email" class="input-space" id="email" required>                   
                </div>

                <div class="container-box">
                    <label for="senha" class="label-input">Senha </label>
                    <input type="password" name="senha" class="input-space" id="senha" required>  
                </div>
                                
                <div class="container-button">
                    <input type="submit" name="submit" id="submit" class="botao">
                </div>
        </form>    
    </div>


</body>
</html>