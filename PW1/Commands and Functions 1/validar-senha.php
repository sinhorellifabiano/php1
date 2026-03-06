<?php
// Passo 1: Definir a senha.
$senha = "Senha123";

// Passo 2: Verificar o comprimento da senha.
if (strlen($senha) < 8) {
    echo "A senha deve ter pelo menos 8 caracteres.";
} elseif (!preg_match('/[A-Z]/', $senha)) {
    echo "A senha deve conter pelo menos uma letra maiúscula.";
} elseif (!preg_match('/[a-z]/', $senha)) {
    echo "A senha deve conter pelo menos uma letra minúscula.";
} elseif (!preg_match('/[0-9]/', $senha)) {
    echo "A senha deve conter pelo menos um número.";
} else {
    echo "Senha Válida!";
}


/**
 * 
 * strlen() para verificar o comprimento
 * preg_match() com expressões regulares para verificar os requisitos 
 * da senha.
 */
?>