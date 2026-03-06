<?php
// Passo 1: Definir o array.
$array = [5, 3, 8, 1, 2];

// Passo 2: Ordenar o array usando a função sort().
sort($array);

// Passo 3: Exibir o array ordenado.
echo "Array ordenado: " . implode(", ", $array);

/**
 * A função sort() ordena o array em ordem crescente. 
 * Usamos implode() para converter o array em uma string separada por vírgulas.
 */
?>