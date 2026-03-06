<?php
// Passo 1: Inicializar os votos.
session_start();
if (!isset($_SESSION["votos"])) {
    $_SESSION["votos"] = ["Opção A" => 0, "Opção B" => 0, "Opção C" => 0];
}

// Passo 2: Registrar o voto.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["voto"])) {
    $opcao = $_POST["voto"];
    $_SESSION["votos"][$opcao]++;
}

// Verificar se o parâmetro "limpar" está presente na URL.
if (isset($_GET["limpar"])) {
  $_SESSION["votos"] = []; // Redefine votos como um array vazio.
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>PW 3 | Revisão | Exercício 8</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="jumbotron text-center" style="margin-bottom:0">
  <h1>Exercício 8</h1>
  <p>Crie um sistema de votação onde o usuário pode votar em opções pré-definidas e ver os resultados.</p> 
</div>

<nav class="navbar navbar-expand-sm bg-dark navbar-dark">
  <a class="navbar-brand" href="#">Navbar</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" href="#">Link</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Link</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="#">Link</a>
      </li>    
    </ul>
  </div>  
</nav>

<div class="container" style="margin-top:30px">
  <div class="row">
    
    <div class="col-sm-8">
      <!-- Passo 3: Criar o formulário HTML -->
        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
        <div class="form-group">
          <label for="usuario">Escolha sua opção:</label>
          <select class="form-control" name="voto" id="voto">
            <option value="Opção A">Opção A</option>
            <option value="Opção B">Opção B</option>
            <option value="Opção C">Opção C</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Votar</button>
        </form>
    </div>
  </div>

  <div>
    <!-- Passo 4: Exibir os resultados. -->
    <ul>
        <?php
        if(isset($_SESSION["votos"])){  
          echo '<h3>Resultados:</h3>';
        ?>
        <?php foreach ($_SESSION["votos"] as $opcao => $votos): ?>
            <li><?= $opcao ?>: <?= $votos ?> voto(s)</li>
        <?php endforeach; ?>
        <?php
        }else{
          echo '<h3>Sem resultados</h3>';
        }
        ?>
    </ul>
  </div>
  <div class="row">
    <div class="col-sm-8">
      <a href="?limpar=1">Limpar Votos</a>
    </div>
  </div>
</div>

<div class="container footer">
  <p>Footer</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
