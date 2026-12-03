<?php

//Fui anotando as partes do codigo que eu sei que se eu só ler não vou entender, pois estou com dificuldade nesta materia

declare(strict_types=1);

//spl_autoload_register() serve para não precisar ficar fazendo require_once manualmente em cada classe. Isso é justamente o que o exercício está pedindo no nível de autoloading com namespaces.
spl_autoload_register(function ($classe) {

    $prefixo = "App\\";

//strpos() é uma função do PHP que procura uma palavra ou trecho de texto dentro de outro texto.
    if (strpos($classe, $prefixo) === 0) {

//strlen() conta quantos caracteres existem em um texto.
//substr() "Pegue o nome da classe, mas retire o prefixo App\.".
//str_replace("\\", "/", ...) troca todas as barras invertidas \ por barras normais /.
        $caminho = "../app/" . str_replace("\\", "/", substr($classe, strlen($prefixo))) . ".php";

        if (file_exists($caminho)) {
            require_once $caminho;
        }
    }
});


if (isset($_GET['url'])) {

    $url = $_GET['url'];

} else {

//: parse_url() pega a URL e PHP_URL_PATH diz que você quer somente o caminho dela.
    $url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    $url = trim($url, "/");
}


if ($url === "") {
    $url = "chamado/index";
}


$partes = explode("/", $url);

//Pegue o primeiro pedaço da URL, coloque a primeira letra em maiúscula e acrescente "Controller" no final.
$controllerNome = ucfirst($partes[0]) . "Controller";
$metodo = $partes[1] ?? "index";

//array_slice($partes, 2) pega os valores que serão enviados para o método do controller.
$parametros = array_slice($partes, 2);


$classe = "App\\Controllers\\" . $controllerNome;


if (!class_exists($classe)) {

    http_response_code(404);

    echo "Erro 404: Controller não encontrado.";

    exit;
}


$controller = new $classe();


if (!method_exists($controller, $metodo)) {

    http_response_code(404);

    echo "Erro 404: Método não encontrado.";

    exit;
}


$controller->$metodo(...$parametros);