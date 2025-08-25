<?php
session_start();
require_once "./router.php";

$request = $_GET['url'] ?? "aluno/buscar";

$router = new Router();
$router->addRota(
    'user/login',
    './app/controllers/ctLogin.php',
    'CtLogin::logar'
);
$router->addRota(
    'aluno/cadastro', 
    './app/controllers/ctAluno.php', 
    'CtAluno::cadastro'
);
$router->addRota(
    'aluno/salvar', 
    './app/controllers/ctAluno.php', 
    'CtAluno::salvar'
);

$router->addRota(
    "aluno/buscar", 
    "./app/controllers/ctAluno.php", 
    "CtAluno::buscar"
);
$router->addRota(
    "aluno/editar", 
    "./app/controllers/ctAluno.php", 
    "CtAluno::editar"
);
$router->addRota(
    "aluno/print", 
    "./app/controllers/ctAluno.php", 
    "CtAluno::print"
);
$router->addRota(
    "aluno/editarok", 
    "./app/controllers/ctAluno.php", 
    "CtAluno::alterar"
);
$router->addRota(
    "aluno/excluir", 
    "./app/controllers/ctAluno.php", 
    "CtAluno::excluir"
);

$user = $_SESSION['systemUser'] ?? $router->run("user/login");  //comentar para desativar a verificação de usuario
$execRetur = $router->run($request) ?? header('location:./aluno/buscar');
exit;

?>