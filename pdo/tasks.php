<?php

class Database {
    private ?PDO $pdo = null;
    private string $host = 'localhost';
    private string $dbname = 'test_db';
    private string $username = 'root';
    private string $password = '';
    
    private function getConnection(): PDO {
        if ($this->pdo === null) {
            $this->pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        }
        return $this->pdo;
    }
    
    public function connect(): string {
        try {
            $this->getConnection();
            return "Подключение успешно";
        } catch (PDOException $e) {
            throw new RuntimeException("Ошибка подключения: " . $e->getMessage());
        }
    }
    
    public function getUsers(): array {
        $stmt = $this->getConnection()->query("SELECT id, name, email FROM users");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function addUser(string $name, string $email): void {
        // Подготовленный запрос с плейсхолдерами ? предотвращает SQL-инъекции
        $stmt = $this->getConnection()->prepare(
            "INSERT INTO users (name, email) VALUES (?, ?)"
        );
        $stmt->execute([$name, $email]);  // Параметры экранируются автоматически
    }
    
    public function deleteUser(int $id): void {
        $stmt = $this->getConnection()->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
    }
}
