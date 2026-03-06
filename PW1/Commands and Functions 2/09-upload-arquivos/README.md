# Exercício 9
Crie um formulário para upload de arquivos e exiba o caminho do arquivo carregado.

## Explicação:
O PHP move o arquivo carregado para o diretório `uploads`.

## enctype="multipart/form-data"

Neste exercício há uma novidade no formulário, a diretiva `enctype="multipart/form-data"` é um atributo essencial em formulários HTML quando você deseja permitir o upload de arquivos.


## O que é enctype?

O atributo `enctype` (abreviação de `"encoding type"`) define o tipo de codificação que será usado para enviar os dados do formulário ao servidor. Ele especifica como os dados serão formatados antes de serem enviados via requisição HTTP.

Por padrão, se o atributo `enctype` não for especificado no formulário, o navegador usa o valor padrão application/x-www-form-urlencoded. Esse formato codifica os dados do formulário como pares chave-valor (por exemplo, `nome=Joao&idade=25`) e é adequado para envio de texto simples.

No entanto, quando você precisa enviar arquivos (como imagens, documentos ou outros tipos de arquivos), o formato padrão não é suficiente. É aqui que entra o `enctype="multipart/form-data"`.


## Por que usar enctype="multipart/form-data"?

Quando você deseja permitir que os usuários enviem arquivos (como imagens, PDFs, etc.) através de um formulário, os dados precisam ser tratados de forma diferente. Arquivos binários (como imagens) não podem ser codificados como texto simples, pois contêm caracteres especiais que podem corromper os dados durante a transmissão.

O `enctype="multipart/form-data"` divide os dados do formulário em várias partes (daí o nome "multipart"), cada uma contendo informações sobre um campo específico. Isso permite que os dados dos arquivos sejam transmitidos sem perda de informações.


## Como funciona enctype="multipart/form-data"?


1. Divisão dos Dados:

- O navegador divide os dados do formulário em várias partes, onde cada parte corresponde a um campo do formulário.

- Para campos de texto, os dados são enviados como texto simples.

- Para campos de arquivo, os dados binários do arquivo são incluídos na requisição.


2. Cabeçalhos de Cada Parte:

- Cada parte do formulário inclui cabeçalhos que descrevem o tipo de dado e o nome do campo.

- Por exemplo, um campo de arquivo pode incluir cabeçalhos como:

```
Content-Disposition: form-data; name="arquivo"; filename="foto.jpg"
Content-Type: image/jpeg

```

3. Envio ao Servidor:

- O navegador envia todas as partes juntas em uma única requisição HTTP POST.

- O servidor recebe os dados e os processa separadamente, permitindo que os arquivos sejam salvos ou manipulados.


## Superglobal $_FILES

A superglobal `$_FILES` em PHP é usada para acessar informações sobre arquivos enviados por meio de formulários HTML. Quando um usuário envia um arquivo através de um formulário, o PHP cria automaticamente uma entrada no array `$_FILES` com detalhes sobre o arquivo enviado. Esses detalhes incluem o nome do arquivo, o tipo MIME, o tamanho, o caminho temporário onde o arquivo foi armazenado e o status do upload.

Vamos explorar essa seção com mais detalhes:


1. O que é $_FILES?

- `$_FILES` é uma superglobal do PHP, o que significa que ela está disponível em todos os escopos do script (não é necessário declará-la como global).

- Ela contém informações sobre arquivos enviados via formulários HTML com o atributo `enctype="multipart/form-data"`.

- A estrutura de `$_FILES` depende do nome do campo `<input type="file">` no formulário.


2. Estrutura de `$_FILES`

Quando um arquivo é enviado, o PHP preenche o array $_FILES com as seguintes chaves:

Exemplo de formulário HTML:

```
<form method="post" action="" enctype="multipart/form-data">
    <label for="arquivo">Escolha um arquivo:</label>
    <input type="file" name="arquivo" id="arquivo" required><br>
    <button type="submit">Enviar</button>
</form>

```

Supondo que o arquivo enviado seja chamado `foto.jpg`, o conteúdo de `$_FILES` será algo como:

```
$_FILES = [
    "arquivo" => [
        "name" => "foto.jpg",          // Nome original do arquivo no computador do usuário.
        "type" => "image/jpeg",        // Tipo MIME do arquivo (ex.: image/jpeg, application/pdf).
        "tmp_name" => "/tmp/php1234.tmp", // Caminho temporário onde o arquivo foi armazenado no servidor.
        "error" => 0,                  // Código de erro (0 significa sucesso).
        "size" => 102400               // Tamanho do arquivo em bytes (102400 bytes = 100 KB).
    ]
];

```

3. Chaves do Array `$_FILES`

Cada entrada no array `$_FILES` possui as seguintes chaves:

- **name**

Representa o nome original do arquivo no computador do usuário.

Por exemplo: `"foto.jpg"`, `"documento.pdf"`, etc.

Atenção: Esse nome pode ser manipulado pelo usuário, então não deve ser confiável diretamente sem validação.


- **type**

Representa o tipo MIME do arquivo enviado.

Exemplos: `"image/jpeg"`, `"application/pdf"`, `"text/plain"`.

Observação: Esse valor também pode ser manipulado pelo cliente, então não deve ser usado como única forma de validação.


- **tmp_name**

Representa o caminho temporário onde o arquivo foi armazenado no servidor após o upload.

O PHP armazena o arquivo temporariamente em uma pasta específica (geralmente `/tmp` no Linux ou outra pasta configurada no `php.ini`).

Você precisará mover o arquivo para um local permanente usando a função `move_uploaded_file()`.


- **error**

Contém um código de erro relacionado ao upload do arquivo.

Valores possíveis:

`0`: Upload bem-sucedido.

`1`: O arquivo excede o limite definido na diretiva `upload_max_filesize` do `php.ini`.

`2`: O arquivo excede o limite definido no formulário (`MAX_FILE_SIZE`).

`3`: O upload foi parcialmente concluído.

`4`: Nenhum arquivo foi enviado.

`6`: Pasta temporária ausente.

`7`: Falha ao gravar o arquivo no disco.

`8`: Upload interrompido por extensão.


- **size**

Representa o tamanho do arquivo em bytes.

Exemplo: `102400` bytes = 100 KB.


4. Exemplo Prático Mais Detalhado

Aqui está um exemplo completo de como usar `$_FILES` para processar um upload de arquivo:


```

<?php
// Verifica se o formulário foi enviado.
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verifica se houve algum erro no upload.
    if ($_FILES["arquivo"]["error"] === UPLOAD_ERR_OK) {
        $nome_arquivo = $_FILES["arquivo"]["name"];       // Nome original do arquivo.
        $caminho_temp = $_FILES["arquivo"]["tmp_name"];   // Caminho temporário.
        $tamanho = $_FILES["arquivo"]["size"];            // Tamanho do arquivo.
        $tipo = $_FILES["arquivo"]["type"];               // Tipo MIME.

        // Define o caminho de destino para o arquivo.
        $caminho_destino = "uploads/" . basename($nome_arquivo);

        // Move o arquivo para o destino final.
        if (move_uploaded_file($caminho_temp, $caminho_destino)) {
            echo "<p>Arquivo '$nome_arquivo' enviado com sucesso!</p>";
            echo "<p>Tamanho: $tamanho bytes</p>";
            echo "<p>Tipo: $tipo</p>";
            echo "<p>Caminho: $caminho_destino</p>";
        } else {
            echo "<p>Falha ao mover o arquivo para o destino.</p>";
        }
    } else {
        // Exibe mensagens de erro com base no código.
        switch ($_FILES["arquivo"]["error"]) {
            case UPLOAD_ERR_INI_SIZE:
                echo "<p>O arquivo excede o limite permitido pelo servidor.</p>";
                break;
            case UPLOAD_ERR_FORM_SIZE:
                echo "<p>O arquivo excede o limite permitido pelo formulário.</p>";
                break;
            case UPLOAD_ERR_PARTIAL:
                echo "<p>O upload foi parcialmente concluído.</p>";
                break;
            case UPLOAD_ERR_NO_FILE:
                echo "<p>Nenhum arquivo foi enviado.</p>";
                break;
            default:
                echo "<p>Ocorreu um erro desconhecido durante o upload.</p>";
        }
    }
}
?>

<!-- Formulário HTML -->
<form method="post" action="" enctype="multipart/form-data">
    <label for="arquivo">Escolha um arquivo:</label>
    <input type="file" name="arquivo" id="arquivo" required><br>
    <button type="submit">Enviar</button>
</form>

```



5. Considerações Importantes

- Validação de Arquivos

Sempre valide o tipo, tamanho e conteúdo dos arquivos antes de movê-los para o destino final.

Use funções como `mime_content_type()` ou `finfo_file()` para verificar o tipo real do arquivo.

Restrinja os tipos de arquivos permitidos (por exemplo, apenas imagens).


- Segurança

Nunca confie no nome original do arquivo (`$_FILES["arquivo"]["name"]`) sem sanitizá-lo.

Use `basename()` para evitar problemas com caminhos relativos ou absolutos.

**Configure permissões adequadas para a pasta de destino.**


- Configurações do PHP

Certifique-se de que as diretivas `upload_max_filesize` e `post_max_size` no `php.ini` estejam configuradas corretamente para o tamanho máximo desejado.


6. Funções Relacionadas

- `move_uploaded_file($tmp_name, $destination)`: Move o arquivo do caminho temporário para o destino final.


- `is_uploaded_file($tmp_name)`: Verifica se o arquivo foi enviado via HTTP POST.


- `unlink($path)`: Remove um arquivo do servidor (útil para deletar arquivos antigos ou inválidos).


## Função move_uploaded_file

A função `move_uploaded_file` é uma função nativa do PHP usada para mover um arquivo carregado (upload) de um local temporário para um destino final no servidor. Ela é fundamental ao lidar com uploads de arquivos, pois garante que o arquivo enviado pelo usuário seja armazenado de forma segura e adequada.

Sintaxe da função:

```
bool move_uploaded_file(string $filename, string $destination)

```

#### Parâmetros:

1. `$filename`: O caminho temporário do arquivo carregado. Esse caminho é fornecido automaticamente pelo PHP após o upload e pode ser acessado através de `$_FILES["nome_do_campo"]["tmp_name"]`.

2. `$destination`: O caminho completo onde o arquivo será movido (incluindo o nome do arquivo). Isso deve ser um **diretório acessível** pelo servidor.


#### Retorno:

- Retorna `true` se o arquivo for movido com sucesso.

- Retorna `false` se houver falha na operação (por exemplo, permissões insuficientes, caminho inválido, etc.).


### Como Funciona

1. Upload do Arquivo:

Quando um formulário HTML envia um arquivo para o servidor usando o atributo `enctype="multipart/form-data"`, o PHP recebe o arquivo e o armazena temporariamente no servidor. O caminho desse arquivo temporário pode ser acessado através de `$_FILES`.

Exemplo:

```
$_FILES["arquivo"]["tmp_name"]; // Caminho temporário do arquivo

```

2. Validação do Upload:

Antes de usar `move_uploaded_file`, é importante validar o arquivo para garantir que ele foi carregado corretamente e atende aos requisitos (como tipo de arquivo, tamanho, etc.). Você pode verificar isso usando as chaves do array `$_FILES`:

- `$_FILES["arquivo"]["error"]`: Contém um código de erro relacionado ao upload (0 significa sucesso).

- `$_FILES["arquivo"]["size"]`: Tamanho do arquivo em bytes.

- `$_FILES["arquivo"]["type"]`: Tipo MIME do arquivo (ex.: image/jpeg).


3. Movendo o Arquivo:

Após a validação, você usa `move_uploaded_file` para mover o arquivo do local temporário para o destino final. O PHP verifica automaticamente se o arquivo foi carregado via **POST** para evitar ataques de manipulação de arquivos.


### Exemplo Completo

HTML (Formulário):

```
<form method="post" action="" enctype="multipart/form-data">
    <label for="arquivo">Escolha um arquivo:</label>
    <input type="file" name="arquivo" id="arquivo" required><br>
    <button type="submit">Enviar</button>
</form>

```

PHP (Processamento do Upload):

```
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["arquivo"])) {
    // Passo 1: Capturar informações do arquivo.
    $nome_arquivo = $_FILES["arquivo"]["name"];
    $caminho_temp = $_FILES["arquivo"]["tmp_name"];
    $tamanho_arquivo = $_FILES["arquivo"]["size"];
    $tipo_arquivo = $_FILES["arquivo"]["type"];
    $erro = $_FILES["arquivo"]["error"];

    // Passo 2: Validar o upload.
    if ($erro === UPLOAD_ERR_OK) {
        // Verificar tamanho máximo (ex.: 2MB).
        if ($tamanho_arquivo > 2 * 1024 * 1024) {
            echo "<p>Erro: O arquivo é muito grande (máximo 2MB).</p>";
        } else {
            // Definir o caminho de destino.
            $diretorio_destino = "uploads/";
            if (!is_dir($diretorio_destino)) {
                mkdir($diretorio_destino, 0755, true); // Cria o diretório se não existir.
            }
            $caminho_destino = $diretorio_destino . basename($nome_arquivo);

            // Passo 3: Mover o arquivo.
            if (move_uploaded_file($caminho_temp, $caminho_destino)) {
                echo "<p>Arquivo enviado com sucesso!</p>";
                echo "<p>Caminho: $caminho_destino</p>";
            } else {
                echo "<p>Falha ao mover o arquivo.</p>";
            }
        }
    } else {
        echo "<p>Ocorreu um erro durante o upload.</p>";
    }
}
?>

```

#### Explicação Detalhada do Código


1. Capturar Informações do Arquivo:

- `$_FILES["arquivo"]["name"]`: Nome original do arquivo no computador do usuário.

- `$_FILES["arquivo"]["tmp_name"]`: Caminho temporário onde o arquivo foi armazenado no servidor.

- `$_FILES["arquivo"]["size"]`: Tamanho do arquivo em bytes.

- `$_FILES["arquivo"]["type"]`: Tipo MIME do arquivo (ex.: image/jpeg).

- `$_FILES["arquivo"]["error"]`: Código de erro relacionado ao upload.


2. Validação:

- Verificamos se `$erro === UPLOAD_ERR_OK` para garantir que o upload ocorreu sem problemas.

- Limitamos o tamanho do arquivo para evitar sobrecarga no servidor.

- Podemos adicionar mais validações, como verificar a extensão do arquivo ou o tipo MIME.


3. Mover o Arquivo:

- Usamos `move_uploaded_file` para mover o arquivo do caminho temporário (`$caminho_temp`) para o destino final (`$caminho_destino`).

- Garantimos que o diretório de destino (`uploads/`) exista antes de mover o arquivo. Se não existir, criamos o diretório com `mkdir()`.


4. Segurança:

- Usamos `basename()` para evitar problemas com caminhos relativos ou caracteres especiais no nome do arquivo.

- Configuramos permissões seguras no diretório de destino (**0755**).



#### Boas Práticas

1. Validação do Tipo de Arquivo:

Verifique sempre o tipo de arquivo permitido. Por exemplo:

```
$extensoes_permitidas = ["jpg", "jpeg", "png", "gif"];
$extensao = strtolower(pathinfo($nome_arquivo, PATHINFO_EXTENSION));
if (!in_array($extensao, $extensoes_permitidas)) {
    echo "<p>Erro: Apenas arquivos JPG, JPEG, PNG e GIF são permitidos.</p>";
}

```


2. Renomeação de Arquivos:

Para evitar conflitos de nomes ou sobrescrita de arquivos, renomeie os arquivos antes de salvá-los:

```
$novo_nome = uniqid() . "." . $extensao;
$caminho_destino = $diretorio_destino . $novo_nome;

```

3. Permissões de Diretório:

Certifique-se de que o diretório de destino tenha permissões adequadas (**leitura/escrita**), mas evite deixá-lo público para evitar acesso não autorizado.


4. Manipulação de Erros:

Sempre trate possíveis erros durante o upload e forneça mensagens claras ao usuário.
