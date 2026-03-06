<?php
// Passo 2: Processar o upload.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["arquivo"])) {
    $nome_arquivo = $_FILES["arquivo"]["name"];
    $caminho_temp = $_FILES["arquivo"]["tmp_name"];
    $caminho_destino = "uploads/" . $nome_arquivo;

    if (move_uploaded_file($caminho_temp, $caminho_destino)) {
        echo "<p>Arquivo enviado com sucesso!</p>";
        echo "<p>Caminho: $caminho_destino</p>";
    } else {
        echo "<p>Falha ao enviar o arquivo.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>PW 3 | Revisão | Exercício 9</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="jumbotron text-center" style="margin-bottom:0">
  <h1>Exercício 9</h1>
  <p>Crie um formulário para upload de arquivos e exiba o caminho do arquivo carregado.</p> 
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
    <!-- Passo 1: Criar o formulário HTML -->
    <div class="col-sm-3">
        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post" enctype="multipart/form-data">
        <div class="form-group">
            <label for="arquivo">Escolha um arquivo:</label>
            <input type="file" name="arquivo" id="arquivo" class="form-control" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Enviar</button>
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
