<?php
// Passo 1: Inicializar a lista de tarefas.
session_start();
if (!isset($_SESSION["tarefas"])) {
    $_SESSION["tarefas"] = [];
}

// Passo 2: Adicionar nova tarefa.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["tarefa"])) {
    $nova_tarefa = $_POST["tarefa"];
    $_SESSION["tarefas"][] = $nova_tarefa;
}

// Passo 3: Limpar a lista de tarefas.
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["limpar_tarefas"])) {
  $_SESSION["tarefas"] = []; // Redefine a lista como um array vazio.
}

// Verificar se o parâmetro "limpar" está presente na URL.
if (isset($_GET["limpar"])) {
  $_SESSION["tarefas"] = []; // Redefine a lista como um array vazio.
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <title>PW 3 | Revisão | Exercício 4</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="css/style.css">

</head>
<body>

<div class="jumbotron text-center" style="margin-bottom:0">
  <h1>Exercício 4</h1>
  <p>Crie uma lista de tarefas onde o usuário pode adicionar novas tarefas e visualizar todas as tarefas adicionadas.</p> 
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
    
    <div class="col-sm-4">
        <form action="<?php echo $_SERVER["PHP_SELF"];?>" method="post">
        <div class="form-group">
            <label for="usuario">Nova tarefa:</label>
            <input type="text" name="tarefa" id="tarefa" placeholder="Adicionar Tarefa" required>
        </div>
        <button type="submit" class="btn btn-primary">Adicionar</button>
        </form>
    </div>
    <div class="col-sm-4">
      <div class="form-group">
        <h3>Lista de Tarefas:</h3>
          <ul>
            <?php foreach ($_SESSION["tarefas"] as $tarefa): ?>
              <li><?= htmlspecialchars($tarefa) ?></li>
            <?php endforeach; ?>          
          </ul>
      </div>
  </div>
  <div class="col-sm-4">
    <!-- Passo 3: Adicionar um botão para limpar a lista -->
    <form method="post" action="<?php echo $_SERVER["PHP_SELF"];?>">
      <button type="submit" name="limpar_tarefas">Limpar Lista</button>
    </form>
  </div>
  <div class="row">
    <div class="col-sm-8">
      <a href="?limpar=1">Limpar Lista</a>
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
