<?php
$host = "localhost:3308";
$usuario = "root";
$senha = "";
$banco = "rede_lhama";


mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conexao = new mysqli($host, $usuario, $senha, $banco);
    $conexao->set_charset("utf8mb4");
// echo "CONECTADO COM SUCESSO";
} catch (mysqli_sql_exception $e) {
    die("Falha na conexão: " . $e->getMessage() . " (código " . $e->getCode() . ")");
}