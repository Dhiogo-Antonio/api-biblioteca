<?php

require_once "C:/Turma2/xampp/htdocs/api-biblioteca/models/Livro.php";
class LivroController
{
    private $model;

    public function __construct($model){
        $this->model = $model;
    }

    public function listarTodosOsLivros(){
        $livros = $this->model->listarTodos();
        if (isset($livros['erro'])) {
            http_response_code(500);
            echo json_encode($livros);
            return;
        }

        echo json_encode($livros);
    }

    public function listarLivro($id){
        echo json_encode($this->model->listarLivroPorId($id));
    }

    public function criarLivro(){
        $dados = json_decode(file_get_contents("php://input"), true);
        $this->model->criarLivro($dados);
        echo json_encode(["message" => "Livro criado com sucesso."]);
    }

    public function atualizarLivro($id){
        $dados = json_decode(file_get_contents("php://input"), true);
        $this->model->atualizarLivro($id, $dados);
        echo json_encode(["message" => "Livro atualizado com sucesso."]);
    }

    public function deletarLivro($id){
       $this->model->deletarLivro($id);
       echo json_encode(["message" => "Livro deletado com sucesso."]);
    }
}
