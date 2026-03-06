<?php
// Passo 2: Processar os dados do formulário.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $peso = $_POST["peso"];
    $altura = $_POST["altura"];
    $altura_formatado = str_replace(',', '.', $altura);

    // Passo 3: Calcular o IMC.
    $imc = $peso / ($altura_formatado * $altura_formatado);

    // Passo 4: Exibir o resultado.
    echo "<p>Seu IMC é: " . number_format($imc, 2, ',', '.') . "</p>";

    echo $altura_formatado . "<br>";

    echo $altura . "<br>";

    echo $peso . "<br>";

    // Passo 5: Classificar o IMC.
    if ($imc < 18.5) {
        echo "<p>Você está abaixo do peso.</p>";
    } elseif ($imc < 24.9) {
        echo "<p>Você está no peso ideal.</p>";
    } elseif ($imc < 29.9) {
        echo "<p>Você está com sobrepeso.</p>";
    } else {
        echo "<p>Você está com obesidade.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>PW 3 | Revisão | Exercício 2</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="jumbotron text-center" style="margin-bottom:0">
  <h1>Exercício 2</h1>
  <p>Crie uma calculadora de Índice de Massa Corporal (IMC) que receba peso e altura do usuário e exiba o resultado.</p> 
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
            <label for="usuario">Peso:</label>
            <input type="number" name="peso" id="peso" step="0.01" class="form-control" placeholder="Digite o Peso">
        </div>
        <div class="form-group">
            <label for="senha">Altura:</label>
            <input type="text" name="altura" id="altura" class="form-control" placeholder="Digite a Altura">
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
