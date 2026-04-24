<?php

class Livro {
    private $pdo;
    private $table_name = "livros";
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function listarTodos() {
        try{
            $stmt = $this->pdo->query("SELECT * FROM {$this->table_name}");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $erro) {
            return ["erro" => true, "message" => "Erro ao listar livros: " . $erro->getMessage()];
        }
    }

    public function listar($id) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->table_name} WHERE id = :id");
            $stmt->bindParam(":id", $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $erro) {
            return ["erro" => true, "message" => "Erro ao listar livro: " . $erro->getMessage()];
        }
    }

    public function criar($dados) {
        try{
            $ip_usuario = $_SERVER['REMOTE_ADDR'] ?? 'Desconecido';
            $stmt = $this->pdo->prepare("INSERT INTO {$this->table_name} (titulo, autor, ano_publicacao, ip_usuario) VALUES (?, ?, ?, ?)");
            $stmt->execute([$dados->nome, $dados->categoria, $dados->paginas, $ip_usuario]);

            return [
                "erro" => false,
                "message" => "Livro criado com sucesso."
            ];
        } catch (PDOException $erro) {
            return ["erro" => true, "message" => "Erro ao criar livro: " . $erro->getMessage()];
        }
    }

    public function atualizar($id, $dados) {
        try{
            $stmt = $this->pdo->prepare("UPDATE {$this->table_name} SET titulo = ?, autor = ?, ano_publicacao = ? WHERE id = ?");
            $stmt->execute([$dados->nome, $dados->categoria, $dados->paginas, $id]);

            return [
                "erro" => false,
                "message" => "Livro atualizado com sucesso."
            ];
        } catch (PDOException $erro) {
            return ["erro" => true, "message" => "Erro ao atualizar livro: " . $erro->getMessage()];
        }
    }

    public function deletar($id) {
        try{
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table_name} WHERE id = ?");
            $stmt->execute([$id]);

            return [
                "erro" => false,
                "message" => "Livro deletado com sucesso."
            ];
        } catch (PDOException $erro) {
            return ["erro" => true, "message" => "Erro ao deletar livro: " . $erro->getMessage()];
        }

    }

    
}   

?>