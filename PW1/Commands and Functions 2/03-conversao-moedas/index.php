<?php
// Passo 2: Processar os dados do formulário.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $valor = $_POST["valor"];
  $moeda = $_POST["moeda"];
  $taxa_cambio = 5.76; // Taxa fictícia de câmbio.

  // Passo 3: Realizar a conversão.
  if ($moeda === "brl_to_usd") {
      $resultado = $valor / $taxa_cambio;
      echo "<p>$valor BRL = $" . number_format($resultado, 2, ',', '.') . " USD</p>";
  } elseif ($moeda === "usd_to_brl") {
      $resultado = $valor * $taxa_cambio;
      echo "<p>$valor USD = R$" . number_format($resultado, 2, ',', '.') . " BRL</p>";
  }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>PW 3 | Revisão | Exercício 3</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="jumbotron text-center" style="margin-bottom:0">
  <h1>Exercício 3</h1>
  <p>Crie um conversor de moedas que permita ao usuário converter valores entre Real (BRL) e Dólar (USD).</p> 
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
        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
        <div class="form-group">
            <label for="usuario">Valor:</label>
            <input type="number" step="0.01" name="valor" id="valor" placeholder="Digite o Valor" required>
        </div>
        <div class="form-group">
          <label for="usuario">Converter para:</label>
          <select class="form-control" name="moeda" id="moeda">
            <option value="brl_to_usd">Real (BRL) para Dólar (USD)</option>
            <option value="usd_to_brl">Dólar (USD) para Real (BRL)</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Calcular</button>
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
