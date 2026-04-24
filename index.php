<?php

header("content-type: application/json");

try{
    require_once "C:/Turma2/xampp/htdocs/api-biblioteca/config/database.php";
    require_once "C:/Turma2/xampp/htdocs/api-biblioteca/models/Livro.php";
    require_once "C:/Turma2/xampp/htdocs/api-biblioteca/controllers/LivroController.php";

    $db =(new Database())->conectar();
    $model = new Livro($db);
    $controller = new LivroController($model);

    require_once "C:/Turma2/xampp/htdocs/api-biblioteca/routes/api.php";

} catch (Throwable $erro) {
    error_log("Error: " . $erro->getMessage());
    http_response_code(500);
    echo json_encode(["erro"=> true, "message" => "An error occurred while processing the request."]);
}



?>