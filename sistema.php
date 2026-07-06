<?php 
    session_start();
    //print_r($_SESSION);
    include_once('config.php');

    if((!isset($_SESSION['email']) == true) and (!isset($_SESSION['senha'])== true)){
        
        unset($_SESSION['email']);
        unset($_SESSION['senha']);
        header('location: login.php');
    }

    $logado= $_SESSION['email'];

    if(!empty($_GET['search'])){
        $data= $_GET['search'];
        $sql= "SELECT * FROM usuarios WHERE idusuarios LIKE '%$data%' OR nome LIKE '%$data%' or email LIKE '%$data%' ORDER BY idusuarios ASC";
    }
    else{
        $sql= "SELECT * FROM usuarios ORDER BY idusuarios ASC";
    }

    $result= $conexao->query($sql);

    //print_r($result);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema</title>
    <link rel="stylesheet" href="style/stylesistema.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<style>
        .tabela-transparente th, 
        .tabela-transparente td {
        /* Cor preta com 30% de opacidade */
            background-color: rgba(0, 0, 0, 0.3) ;
            color: white; /* Ajuste a cor do texto para contrastar */
            font-size: 18px;
        }

        
    
    </style>
</head>
<body>
    
    <div class="cabecalho">   
            <p class="logo">PSistem</p>
        
            <div class="b-sair-espaço">
                <a href="exit.php" class="b-sair">Sair</a> 
            </div>            
    </div>
    
    <div class="txtarea">
        <?php 
            echo "<h1>Bem-vindo <u>$logado</u></h1>";
        ?>
    </div>

    <div id="box-search">

        <input type="search" class="form-control w-60" name="search" id="search" placeholder="Pesquisar">
        
        <button onclick="searchData()"  class='btn btn-sm btn-primary'>
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-search" viewBox="0 0 16 16">
                <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0"/>
             </svg>
        </button> 

    </div>

    <div class="m-5">
    <table class="table table-hover bg-transparent tabela-transparente">
        <thead>
            <tr>
                <th scope="col" >#</th>
                <th scope="col">Nome </th>
                <th scope="col">Senha</th>
                <th scope="col">Email</th>
                <th scope="col">Telefone </th>
                <th scope="col">Sexo</th>
                <th scope="col">Data de Nascimento</th>
                <th scope="col">Cidade</th>
                <th scope="col">Estado</th>
                <th scope="col">Endereço</th>
                <th scope="col" >Edit</th>
                <th scope="col" >Delet</th>
            </tr>
        </thead>

        <tbody >
            <?php 
                while($user_data=mysqli_fetch_assoc($result)){
                    echo "<tr>";
                    echo "<td>". $user_data['idusuarios']."</td>";
                    echo "<td>". $user_data['nome']."</td>";
                    echo "<td>". $user_data['senha']."</td>";
                    echo "<td>". $user_data['email']."</td>";
                    echo "<td>". $user_data['telefone']."</td>";
                    echo "<td>". $user_data['sexo']."</td>";
                    echo "<td>". $user_data['data_nasc']."</td>";
                    echo "<td>". $user_data['cidade']."</td>";
                    echo "<td>". $user_data['estado']."</td>";
                    echo "<td>". $user_data['endereco']."</td>";
                    echo "<td> 
                            <a class='btn btn-sm btn-primary' href='edit.php?id=$user_data[idusuarios]'>
                                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-pencil' viewBox='0 0 16 16'>
                                    <path d='M12.146.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1 0 .708l-10 10a.5.5 0 0 1-.168.11l-5 2a.5.5 0 0 1-.65-.65l2-5a.5.5 0 0 1 .11-.168zM11.207 2.5 13.5 4.793 14.793 3.5 12.5 1.207zm1.586 3L10.5 3.207 4 9.707V10h.5a.5.5 0 0 1 .5.5v.5h.5a.5.5 0 0 1 .5.5v.5h.293zm-9.761 5.175-.106.106-1.528 3.821 3.821-1.528.106-.106A.5.5 0 0 1 5 12.5V12h-.5a.5.5 0 0 1-.5-.5V11h-.5a.5.5 0 0 1-.468-.325'/>
                                </svg> 
                            </a>
                        </td>";
                    echo "<td> 
                            <a class='btn btn-sm btn-danger' href='delete.php?id=$user_data[idusuarios]'>
                                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3-fill' viewBox='0 0 16 16'>
                                <path d='M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5'/>
                                </svg>
                            </a>
                        </td>";
                    echo "</tr>";
                }
            ?>
        </tbody>
    </table>
    </div>
    
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
    <script>
        var search= document.getElementById('search');
        search.addEventListener("keydown", function(event){
            if (event.key ==="Enter"){
                searchData();
            }
        });
        function searchData(){
            window.location= 'sistema.php?search=' + search.value;
        }
    </script>
</html>