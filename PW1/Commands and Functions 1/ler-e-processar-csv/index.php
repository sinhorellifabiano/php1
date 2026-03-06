<?php
// Passo 1: Abrir o arquivo CSV.
$arquivo = fopen("dados.csv", "r");

// Passo 2: Ler e exibir cada linha do arquivo.
while (($linha = fgetcsv($arquivo)) !== false) {
    echo implode(" | ", $linha) . "<br>";
}

// Passo 3: Fechar o arquivo.
fclose($arquivo);

/**
 * Usamos fopen() para abrir o arquivo, 
 * fgetcsv() para ler cada linha como um array e 
 * implode() para formatar os dados antes de exibi-los.
 */
?>