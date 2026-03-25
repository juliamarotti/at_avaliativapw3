<?php
header("Content-Type: application/json; charset=utf-8");

$titulo = $_POST["titulo"] ?? "";
$data   = $_POST["data"] ?? "";
$local  = $_POST["local"] ?? "";
$id = 4;

echo json_encode([
    "status" => "sucesso",
    "metodo" => "POST",
    "tema" => "Agenda de Eventos da ETEC",
    "mensagem" => "Evento cadastrado com sucesso.",
    "evento" => [
        "id" => $id,
        "titulo" => $titulo,
        "data" => $data,
        "local" => $local
    ]
]);