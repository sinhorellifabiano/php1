<?php
// Passo 2: Processar a pesquisa.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $texto = $_POST["texto"];
  $palavra = $_POST["palavra"];

  // Passo 3: Contar ocorrências da palavra.
  $ocorrencias = substr_count(strtolower($texto), strtolower($palavra));

  echo "<p>A palavra '$palavra' aparece $ocorrencias vez(es) no texto.</p>";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>PW 3 | Revisão | Exercício 6</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="jumbotron text-center" style="margin-bottom:0">
  <h1>Exercício 6</h1>
  <p>Crie uma ferramenta que permita ao usuário pesquisar palavras em um texto fornecido.</p> 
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
        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
        <div class="form-group">
          <label for="comprimento">Texto:</label>
          <textarea name="texto" id="texto" rows="5" cols="50" required></textarea><br>
          <label for="palavra">Palavra a ser pesquisada:</label>
          <input type="text" name="palavra" id="palavra" required><br>                
        </div>
        
        <button type="submit" class="btn btn-primary">Pesquisar</button>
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
