<?php

class Database {
    private $host = 'localhost';
    private $db_name = 'biblioteca';
    private $username = 'root';
    private $password = '';
    

    public function conectar() {
        try {
            $pdo = new PDO("mysql:host={$this->host};dbname={$this->db_name}", $this->username, $this->password);
            $pdo->exec("set names utf8");
        } catch(PDOException $erro) {
            echo "Connection error: " . $erro->getMessage();
        }
        return null;
    }
}


?>