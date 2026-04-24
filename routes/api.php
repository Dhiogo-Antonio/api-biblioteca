<?php

$request = $_SERVER['REQUEST_URI'];
$ip = $_SERVER['REMOTE_ADDR'];

$method = $_SERVER['REQUEST_METHOD'];

$request = explode('/', trim($request, '/'));

if ($request[1] !== 'livros') {
    http_response_code(404);
    echo json_encode(["erro" => true, "message" => "Rota não encontrada."]);
    exit;

    $id = $request[2] ?? null;

    switch ($method) {
        case 'GET':
            if ($id) {
                $controller->listarLivro($id);
            } else {
                $controller->listarTodosOsLivros();
            }   
            break;
        case 'POST':
            $controller->criarLivro();
            break;
        case 'PUT':
            if ($id) {
                $controller->atualizarLivro($id);
            } else {
                http_response_code(400);
                echo json_encode(["erro" => true, "message" => "ID do livro é necessário para atualização."]);
            }
            break;
        case 'DELETE':
            $controller->deletarLivro($id);
            break;

        default:
            echo json_encode(["erro" => true, "message" => "Método HTTP não permitido."]);
    }
}
