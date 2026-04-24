<?php

class Livro {
    private $conn;
    private $table_name = "livros";

    public $id;
    public $titulo;
    public $autor;
    public $ano_publicacao;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Métodos para CRUD (Create, Read, Update, Delete) podem ser adicionados aqui
}   

?>