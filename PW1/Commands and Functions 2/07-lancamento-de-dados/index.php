<?php
// Passo 2: Processar a pesquisa.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $num_dados = $_POST["dados"];
    $num_faces = $_POST["faces"];
    $resultados = [];

    for ($i = 0; $i < $num_dados; $i++) {
        $resultados[] = rand(1, $num_faces);
    }

    echo "<p>Resultados: " . implode(", ", $resultados) . "</p>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>PW 3 | Revisão | Exercício 7</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="jumbotron text-center" style="margin-bottom:0">
  <h1>Exercício 7</h1>
  <p>Crie um simulador de lançamento de dados que permita ao usuário escolher o número de dados e faces.</p> 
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
    
    <div class="col-sm-3">
      <!-- Passo 1: Criar o formulário HTML -->
        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
        <div class="form-group">
          <label for="dados">Número de dados:</label>
          <input type="number" name="dados" id="dados" min="1" required>
          <label for="faces">Número de faces:</label>
          <input type="number" name="faces" id="faces" min="4" required><br>                
        </div>
        
        <button type="submit" class="btn btn-primary">Lançar Dados</button>
        </form>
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
