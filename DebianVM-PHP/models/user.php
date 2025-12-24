<?php
require_once __DIR__ . '/../config/Database.php';

class User {

    private PDO $db;
    private string $table = "usuario";

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function index() {
        $sql = "SELECT * FROM {$this->table}";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function insert(string $nombre, string $email, string $password): bool {
        $sql = "INSERT INTO {$this->table} (nombre, email, password)
                VALUES (:nombre, :email, :password)";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nombre'   => $nombre,
            'email'    => $email,
            'password' => $password
        ]);
    }

}
