<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Coletar os dados do formulário
    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $mensagem = $_POST["mensagem"];

    // Processar os dados (por exemplo, enviar e-mail, salvar no banco de dados, etc.)
    
    // Exemplo simples: imprimir os dados na tela
    echo "<h2>Dados Recebidos:</h2>";
    echo "<p><strong>Nome:</strong> $nome</p>";
    echo "<p><strong>E-mail:</strong> $email</p>";
    echo "<p><strong>Mensagem:</strong> $mensagem</p>";
} else {
    // Se alguém tentar acessar diretamente este script, redirecionar para o formulário
    header("Location: form-1.html");
}
?>
