<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "ex_empresa1_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Consultar valores da tabela função
$sql = "SELECT * FROM ex_empresa1_db.tbl_funcao";
$result = $conn->query($sql);

$conn->close();

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>CRUD - Empresa 1</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  
</head>
<body>

<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <!-- Brand -->
  <a class="navbar-brand" href="#">CRUD</a>

  <!-- Links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" href="../">Home</a>
    </li>    

    <!-- Dropdown -->
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
        Cadastrar
      </a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="../cadastrar/cad-funcao.php">Função</a>
        <a class="dropdown-item" href="#">Departamento</a>
        <a class="dropdown-item" href="#">Funcionário</a>
      </div>
    </li>

    <!-- Dropdown -->
    <li class="nav-item dropdown">
      <a class="nav-link dropdown-toggle" href="#" id="navbardrop" data-toggle="dropdown">
        Consultar
      </a>
      <div class="dropdown-menu">
        <a class="dropdown-item" href="#">Função</a>
        <a class="dropdown-item" href="#">Departamento</a>
        <a class="dropdown-item" href="#">Funcionário</a>
      </div>
    </li>
  </ul>
</nav>

<div class="jumbotron text-center">
  <h1>Gerenciamento de Funcionários</h1>
  <p>Cadastre aqui as funções de sua Empresa</p> 
</div>
  
<div class="container">
  <h2>Funções Cadastradas</h2>
  <p>Consulte na tabela abaixo as funções da Empresa:</p>            
  <table class="table table-striped">
    <thead>
      <tr>
        <th>Código</th>
        <th>Nome</th>
      </tr>
    </thead>
    <tbody>
        <?php
        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo '<tr>';
                echo '<td>' . $row['codigo'] . '</td>';
                echo '<td>' . $row['nomeFuncao'] . '</td>';
                echo '</tr>';
            }
        }else{
            echo '<tr>';
            echo '<td>Sem dado</td>';
            echo '<td>Sem dado</td>';
            echo '</tr>';
        }
        ?>
            
    </tbody>
  </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
