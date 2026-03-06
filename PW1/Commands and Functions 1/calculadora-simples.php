<?php
// Passo 1: Definir os números e a operação.
$numero1 = 10;
$numero2 = 5;
$operacao = "+";

// Passo 2: Realizar a operação com base no operador.
switch ($operacao) {
    case '+':
        $resultado = $numero1 + $numero2;
        break;
    case '-':
        $resultado = $numero1 - $numero2;
        break;
    case '*':
        $resultado = $numero1 * $numero2;
        break;
    case '/':
        $resultado = $numero1 / $numero2;
        break;
    default:
        $resultado = "Operação inválida.";
}

// Passo 3: Exibir o resultado.
echo "Resultado: $resultado";

/**
 * Usamos uma estrutura switch para determinar qual operação matemática 
 * realizar com base no operador fornecido.
 */
?>