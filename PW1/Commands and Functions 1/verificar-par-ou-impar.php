<?php
// Passo 1: Definir o número.
$numero = 7;

// Passo 2: Verificar se o número é par ou ímpar usando o operador %.
if ($numero % 2 == 0) {
    echo "$numero é par.";
} else {
    echo "$numero é ímpar.";
}

/**
 * O operador % retorna o resto da divisão. 
 * Se o resto for zero, o número é par; caso contrário, é ímpar.
 */
?>