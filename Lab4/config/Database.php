<?php
class Database
{
    private string $host     = "localhost";
    private int    $port     = 3306;          
    private string $username = "root";
    private string $password = "";
    private string $database = "nguyenquangthang_mydb1"; 

    public function getConnection(): mysqli
    {
        try {
            $conn = new mysqli(
                $this->host,
                $this->username,
                $this->password,
                $this->database,
                $this->port
            );
        } catch (mysqli_sql_exception $e) {

            die("Kết nối CSDL thất bại: " . htmlspecialchars($e->getMessage()));
        }

        if ($conn->connect_errno) {
            die("Kết nối CSDL thất bại: " . htmlspecialchars($conn->connect_error));
        }

        $conn->set_charset("utf8mb4");

        return $conn;
    }
}
