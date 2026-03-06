<?php
// Passo 1: Definir a string.
$texto = "Olá, mundo!";

// Passo 2: Usar preg_match_all() para encontrar vogais.
preg_match_all('/[aeiou]/i', $texto, $matches);

// Passo 3: Contar as vogais encontradas.
$vogais = count($matches[0]);

// Passo 4: Exibir o resultado.
echo "Número de vogais: $vogais";

/**
 * Usamos preg_match_all() com a expressão regular /[aeiou]/i para 
 * encontrar todas as vogais (maiúsculas ou minúsculas). 
 * Depois, contamos os resultados.
 */
?>