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
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $funcao = test_input($_POST["funcao"]);

  // Inserir dados na tabela de valores do ESP32
  $sql = "INSERT INTO ex_empresa1_db.tbl_funcao (nomeFuncao) VALUES ('$funcao')";

  if ($conn->query($sql) === TRUE) {
      echo "Cadastrados efetuado com sucesso!";
  } else {
      echo "Erro: " . $sql . "<br>" . $conn->error;
  }

$conn->close();
}
//importante para não sofrer ataque hacker no site
function test_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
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
        <a class="dropdown-item" href="#">Função</a>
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
        <a class="dropdown-item" href="../consultar/lista-funcao.php">Função</a>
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
  <h2>Cadastrar Função</h2>
  <p>Use o formulário para cadastrar as funções existentes na empresa:</p>
  <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
    <div class="row">
      <div class="col">
        <input type="text" class="form-control" id="text" placeholder="Digite o nome da Função" name="funcao">
      </div>
    </div>
    <button type="submit" class="btn btn-primary mt-3">Cadastrar</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
