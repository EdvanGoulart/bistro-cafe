<?php

require "src/conexao-bd.php";
require "src/Modelo/Produto.class.php";
require "src/Repositorio/ProdutoRepositorio.class.php";

$preodutoRepositorio = new ProdutoRepositorio($pdo);
$preodutoRepositorio->deletar($_POST['id']);

header("Location: admin.php");
