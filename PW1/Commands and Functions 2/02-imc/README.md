# Exercício 2
Crie uma calculadora de Índice de Massa Corporal (IMC) que receba peso e altura do usuário e exiba o resultado.

## Explicação: 
O formulário recebe peso e altura, e o PHP calcula o IMC usando a fórmula peso / (altura²).

## Conversão e formatação:
### Entrada
No formulário foi utilizado a Tag input com atributo "number" <input type="number"> 
Entrada numérica de 0 a 9 e suas combinações
Junto com o "number" pode se usar as seguintes funcionalidades:

### step="0.01"
Permite números com até 2 casas decimais
Controla a precisão das setinhas de incremento/decremento

### type="number"
Exibe um teclado numérico em dispositivos móveis
Bloqueia caracteres não numéricos

### Validação automática
Impede valores fora do formato numérico
Valores devem usar . como separador decimal