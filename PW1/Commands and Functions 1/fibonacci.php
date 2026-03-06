<?php
// Passo 1: Definir os dois primeiros números da sequência.
$num1 = 0;
$num2 = 1;

// Passo 2: Exibir os dois primeiros números.
echo "$num1, $num2";

// Passo 3: Usar um loop para gerar os próximos números.
for ($i = 3; $i <= 10; $i++) {
    $proximo = $num1 + $num2;
    echo ", $proximo";
    $num1 = $num2;
    $num2 = $proximo;
}

/**
 *  A sequência de Fibonacci começa com 0 e 1, 
 * e cada número subsequente é a soma dos dois anteriores. 
 * Usamos um loop for para gerar os próximos números.
 */

?>