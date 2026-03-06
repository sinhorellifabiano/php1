# Exercício 6
Pesquisa de Palavras em Texto - Crie uma ferramenta que permita ao usuário pesquisar palavras em um texto fornecido.

## Explicação:
O PHP usa substr_count() para contar quantas vezes a palavra aparece no texto.

De forma mais detalhada, a função substr_count() em PHP é uma ferramenta simples e eficiente para contar o número de vezes que uma substring (uma palavra ou sequência de caracteres) aparece dentro de uma string maior. No entanto, ela não "sabe" explicitamente quando uma palavra começa ou termina no sentido linguístico (como separar palavras por espaços ou pontuação). Em vez disso, ela realiza uma busca literal dentro da string.

Como substr_count() Funciona:
1- Busca Literal:
- A função substr_count() procura pela substring exata fornecida como argumento dentro da string principal.

- Ela não considera automaticamente delimitadores como espaços, vírgulas ou outros sinais de pontuação. Se a substring for encontrada exatamente como escrita, ela será contada.

2- Exemplo Básico:
```
$texto = "gato gatos gatorrino";
$palavra = "gato";
echo substr_count($texto, $palavra); // Saída: 3

```
Neste exemplo, a palavra "gato" é encontrada três vezes:
- Uma vez como "gato".
- Outra vez dentro de "gatos".
- E outra vez dentro de "gatorrino".
Isso ocorre porque substr_count() não diferencia palavras isoladas de partes de outras palavras.

3- Sensibilidade a Maiúsculas e Minúsculas:
Por padrão, substr_count() diferencia maiúsculas e minúsculas. Para tornar a busca insensível a maiúsculas/minúsculas, você pode converter ambas as strings para minúsculas usando strtolower() antes de realizar a contagem:
```
$texto = "Gato gato GaTo";
$palavra = "gato";
echo substr_count(strtolower($texto), strtolower($palavra)); // Saída: 3

```

4- Limitações:
- Como mencionado anteriormente, substr_count() não identifica palavras isoladas automaticamente. Para garantir que apenas palavras completas sejam contadas, você precisa adicionar lógica adicional.

## Contando Palavras Completas:
Se você deseja contar apenas palavras completas (e não partes de outras palavras), é necessário usar expressões regulares (preg_match_all()) ou dividir a string em palavras individuais usando explode() ou preg_split(). 

Exemplo com Expressões Regulares:
```
$texto = "O gato é um animal. Gatos são felinos.";
$palavra = "gato";

// Usar preg_match_all para encontrar a palavra completa.
$padrao = '/\b' . preg_quote($palavra, '/') . '\b/i'; // \b significa limite de palavra
preg_match_all($padrao, $texto, $matches);

echo "A palavra '$palavra' aparece " . count($matches[0]) . " vez(es).";

```
## Explicando:

- `\b` é um metacaractere que representa o limite de uma palavra (antes ou depois de uma palavra).
- `preg_quote()` é usada para escapar caracteres especiais na palavra, garantindo que ela seja tratada literalmente.
- O modificador `i` torna a busca insensível a maiúsculas e minúsculas.

Resultado:

A palavra `"gato"` aparece 1 vez , pois `"gatos"` não é considerada uma correspondência válida.

## Usando explode() para Dividir Texto em Palavras:
Outra abordagem é dividir o texto em palavras usando `explode()` ou `str_word_count()` e contar manualmente:

Exemplo com explode():

```
$texto = "O gato é um animal. Gatos são felinos.";
$palavra = "gato";

// Dividir o texto em palavras (considerando espaços).
$palavras = explode(" ", $texto);

// Contar quantas vezes a palavra aparece.
$contador = 0;
foreach ($palavras as $p) {
    if (strtolower(trim($p, ".,!?")) === strtolower($palavra)) {
        $contador++;
    }
}

echo "A palavra '$palavra' aparece $contador vez(es).";

```
## Explicação:

- `explode(" ", $texto)` divide o texto em palavras com base nos espaços.
- `trim($p, ".,!?")` remove pontuações ao redor das palavras.
- `strtolower()` torna a comparação insensível a maiúsculas e minúsculas.

Resultado:

A palavra `"gato"` aparece 1 vez , pois `"gatos"` é ignorada.