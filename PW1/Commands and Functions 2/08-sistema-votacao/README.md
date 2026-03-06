# Exercício 8
Sistema de Votação - Crie um sistema de votação onde o usuário pode votar em opções pré-definidas e ver os resultados.

## Explicação: 
Usamos `$_SESSION` para armazenar os votos e exibi-los dinamicamente.


```
$_SESSION["votos"] = ["Opção A" => 0, "Opção B" => 0, "Opção C" => 0];

```

Essa linha está inicializando uma variável de sessão (`$_SESSION`) com um array associativo que representa os votos para diferentes opções. Vamos desmembrar cada parte para entender melhor:


1. $_SESSION:


- `$_SESSION` é uma superglobal do PHP usada para armazenar dados que persistem durante toda a sessão de um usuário no site.

- Uma sessão éiniciada quando o usuário acessa o site e permanece ativa até que o navegador seja fechado ou a sessão expire.

- Os dados armazenados em $_SESSION ficam disponíveis em várias páginas do site enquanto a sessão estiver ativa.

Por exemplo:

```
session_start(); // Inicia a sessão (obrigatório antes de usar $_SESSION).
$_SESSION["nome"] = "João"; // Armazena o nome do usuário na sessão.

```

No nosso caso, estamos usando `$_SESSION` para armazenar os votos de um sistema de votação.


2. `$_SESSION["votos"]`:

- Aqui, estamos criando uma chave chamada `"votos"` dentro da superglobal `$_SESSION`.

- Essa chave será usada para armazenar um array associativo que contém os votos para diferentes opções.


3. O Array Associativo:

O valor atribuído à chave `"votos"` é um array associativo :

```
["Opção A" => 0, "Opção B" => 0, "Opção C" => 0]

```

- Um array associativo é um tipo de array onde as chaves são strings (ou outros tipos não numéricos) e os valores podem ser qualquer tipo de dado.

- No nosso caso:
- `"Opção A"`, `"Opção B"`, e `"Opção C"` são as chaves do array.

- `0` é o valor inicial associado a cada chave.


4. O Que Significa Esse Array?

- O array representa as opções de votação e a quantidade de votos recebidos por cada uma delas.

Por exemplo:

```
["Opção A" => 0, "Opção B" => 0, "Opção C" => 0]

```

`"Opção A" => 0`: A opção "A" ainda não recebeu nenhum voto.
`"Opção B" => 0`: A opção "B" também não recebeu nenhum voto.
`"Opção C" => 0`: A opção "C" também não recebeu nenhum voto.


5. Por Que Usar Isso em $_SESSION?

- Ao armazenar esse array associativo em `$_SESSION`, garantimos que os votos persistam entre diferentes requisições HTTP (por exemplo, quando o usuário envia um formulário ou navega entre páginas).


- Sem isso, os votos seriam redefinidos a cada nova requisição, já que o PHP não mantém automaticamente o estado entre requisições.


6. Exemplo Prático:

Suponha que o usuário vote na "Opção A". Podemos incrementar o número de votos assim:

```
$_SESSION["votos"]["Opção A"]++;

```

Isso aumentará o valor associado à chave "Opção A" em 1.

Se quisermos exibir os resultados dos votos, podemos fazer algo como:

```
foreach ($_SESSION["votos"] as $opcao => $votos) {
    echo "$opcao: $votos votos<br>";
}

```

7. Resumo do Funcionamento:

- A linha inicializa um array associativo dentro da variável de sessão `$_SESSION`.

- Esse array representa as opções de votação (`"Opção A"`, `"Opção B"`, `"Opção C"`) e seus respectivos votos iniciais (todos começam com `0`).

- O uso de `$_SESSION` garante que os votos sejam preservados durante a sessão do usuário.
