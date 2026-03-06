<?php
// Passo 1: Definir o número.
$numero = 5;

// Passo 2: Inicializar o fatorial como 1.
$fatorial = 1;

// Passo 3: Usar um loop para calcular o fatorial.
for ($i = 1; $i <= $numero; $i++) {
    $fatorial *= $i;
}

// Passo 4: Exibir o resultado.
echo "O fatorial de $numero é $fatorial.";

/**
 * O fatorial de um número é calculado multiplicando todos os inteiros 
 * de 1 até o número. 
 * Usamos um loop for para realizar essa multiplicação.
 * ---
 * O operador *= multiplica o valor atual de uma variável pelo 
 * valor à direita do operador e atualiza a variável com o resultado 
 * dessa multiplicação.
 */

?>