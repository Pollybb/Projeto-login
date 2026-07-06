<?php 

//print_r($_REQUEST);

session_start();

    if(isset($_POST['submit']) 
        && !empty($_POST['email']) 
        && !empty($_POST['senha']))
    {
        //acessa
        include_once('config.php');
        $email = $_POST['email'];
        $senha = $_POST['senha'];

        //print_r('Email: ' . $email);
        //print_r('Senha: ' . $senha);

        $sql= "SELECT * FROM usuarios WHERE email = '$email' and senha= '$senha' ";

        $result= $conexao->query($sql);

        //print_r($result);

        if(mysqli_num_rows($result) < 1){
            //conferindo se a conta é existete no banco
            //print_r('Não existe');

            unset($_SESSION['email']);
            unset($_SESSION['senha']);

            header('location: login.php');

        }else{

            //print_r('Existe');

            $_SESSION['email']= $email;
            $_SESSION['senha']= $senha;
            header('location: sistema.php');

        }


    }else{
        //não acessa
        header('Location: login.php');
    }



?>