<?php
require_once __DIR__ . '/../config.php';

class Database
{
    private mysqli $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        $this->conn->set_charset('utf8mb4');
    }

    public function getConnection(): mysqli
    {
        return $this->conn;
    }

    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc() ?: null;
    }

    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        $role = "user"; // Role publik selalu user, tidak boleh dipilih dari form.
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        return $stmt->execute();
    }

    public function getArticles(): array
    {
        $result = $this->conn->query(
            "SELECT artikel.*, users.nama AS nama_penulis
             FROM artikel LEFT JOIN users ON artikel.created_by = users.id
             ORDER BY artikel.id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArticle(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    }

    public function addArticle(string $judul, string $isi, int $userId): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi, created_by) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("ssi", $judul, $isi, $userId);
        return $stmt->execute();
    }

    public function updateArticle(int $id, string $judul, string $isi): bool
    {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArticle(int $id): bool
    {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function __destruct()
    {
        if (isset($this->conn)) {
            $this->conn->close();
        }
    }
}
