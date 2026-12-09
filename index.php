<?php

use Controllers\BancoController;
use Views\VistaBanco;

spl_autoload_register(function (string $class) {
    $path = __DIR__ . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR;
    $path .= str_replace("\\", DIRECTORY_SEPARATOR, $class) . '.php';
    require_once $path;
});

$vista = new VistaBanco();
$controller = new BancoController($vista);

echo $controller->mostrarBanco();
