
<?php

class Database
{
    private $conn;

    public function __construct()
    {
        $host = "localhost";
        $dbname = "lab10web"; // Sesuaikan dengan nama database kamu
        $username = "root";
        $password = "";

        try {
            $this->conn = new PDO(
                "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
                $username,
                $password
            );

            $this->conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {
            error_log($e->getMessage());
            throw $e;
        }
    }

    public function findUserByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$email]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function registerUser($nama, $email, $hash)
    {
        $sql = "INSERT INTO users
                (nama, email, password_hash, role)
                VALUES (?, ?, ?, 'user')";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            $nama,
            $email,
            $hash
        ]);
    }
}
