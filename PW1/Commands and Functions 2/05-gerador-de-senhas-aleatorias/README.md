# Exercício 5
Crie um gerador de senhas aleatórias que permita ao usuário escolher o comprimento da senha.

## Explicação:
O PHP gera uma senha aleatória com base no comprimento fornecido pelo usuário.

## Como está gerando a senha

### $senha .=
O operador .= é usado para concatenar uma string à variável $senha.
Isso significa que o valor à direita do operador será adicionado ao final da string já existente em $senha.

Por exemplo:
$senha = "abc";
$senha .= "123"; // Resultado: $senha agora é "abc123"
No contexto do gerador de senhas, isso significa que cada caractere gerado será adicionado ao final da senha.

### $caracteres[rand(0, strlen($caracteres) - 1)]
Esta parte é responsável por selecionar um caractere aleatório da string $caracteres. Vamos dividi-la ainda mais:

#### $caracteres
$caracteres - é uma string que contém todos os caracteres possíveis que podem ser usados na senha. Por exemplo:

$caracteres = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()";

Neste caso, $caracteres inclui letras minúsculas, maiúsculas, números e símbolos.

#### strlen($caracteres)
A função strlen() retorna o comprimento (número de caracteres) da string $caracteres.

Por exemplo, se $caracteres for "abc", então strlen($caracteres) retornará 3.

#### rand(0, strlen($caracteres) - 1)
A função rand() gera um número inteiro aleatório dentro de um intervalo especificado.

No caso, o intervalo vai de 0 até strlen($caracteres) - 1, que representa os índices válidos da string $caracteres.

Por exemplo, se $caracteres tiver 10 caracteres, os índices válidos serão de 0 a 9.

#### $caracteres[...]
Aqui, estamos acessando um caractere específico da string $caracteres usando o índice gerado por rand().
$caracteres = "abc";
echo $caracteres[1]; // Saída: "b"

Portanto, $caracteres[rand(0, strlen($caracteres) - 1)] seleciona um caractere aleatório da string $caracteres.

## A linha completa:
$senha .= $caracteres[rand(0, strlen($caracteres) - 1)];

### Funcionando:
1. Gera um número aleatório entre 0 e strlen($caracteres) - 1 usando rand().
2. Usa esse número como índice para selecionar um caractere aleatório da string $caracteres.
3. Concatena esse caractere ao final da string $senha.

## Exemplo Prático Reduzido
Supondo que:
$caracteres = "abc123";
$senha = "";

Se executarmos a linha várias vezes:
$senha .= $caracteres[rand(0, strlen($caracteres) - 1)];

O resultado pode ser algo como:

- Primeira execução: $senha = "b"
- Segunda execução: $senha = "b3"
- Terceira execução: $senha = "b3a"

