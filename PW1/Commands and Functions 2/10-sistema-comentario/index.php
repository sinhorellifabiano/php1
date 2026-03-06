<?php
// Passo 1: Inicializar os comentários.
session_start();
if (!isset($_SESSION["comentarios"])) {
    $_SESSION["comentarios"] = [];
}

// Passo 2: Adicionar novo comentário.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["comentario"])) {
    $novo_comentario = $_POST["comentario"];
    $_SESSION["comentarios"][] = $novo_comentario;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>PW 3 | Revisão | Exercício 10</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="jumbotron text-center" style="margin-bottom:0">
  <h1>Exercício 10</h1>
  <p>Crie um sistema de comentários onde o usuário pode adicionar comentários e visualizá-los.</p> 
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
    <!-- Passo 3: Criar o formulário HTML -->
    <div class="col-sm-8">
        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
        <div class="form-group">
            <label for="comentario">Deixe seu comentário:</label>
            <textarea name="comentario" id="comentario" rows="3" cols="50" required></textarea><br>
        </div>
        <button type="submit" class="btn btn-primary">Enviar</button>
        </form>
    </div>
  </div>
  <!-- Passo 4: Exibir os comentários. -->
  <h3>Comentários:</h3>
  <ul>
      <?php foreach ($_SESSION["comentarios"] as $comentario): ?>
          <li><?= htmlspecialchars($comentario) ?></li>
      <?php endforeach; ?>
  </ul>
</div>

<div class="container footer">
  <p>Footer</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
