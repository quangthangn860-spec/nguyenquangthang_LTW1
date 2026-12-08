<?php
/**
 * Lớp kết nối MySQL bằng MySQLi (Object-Oriented).
 * Thông tin mặc định của XAMPP: localhost, port 3306, root, mật khẩu rỗng.
 */
class Database
{
    private string $host     = "localhost";
    private int    $port     = 3306;          // đổi nếu MySQL của bạn dùng port khác
    private string $username = "root";
    private string $password = "";
    private string $database = "nguyenquangthang_mydb1"; // đổi thành tên CSDL của bạn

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
            // PHP 8.1+ ném exception khi kết nối thất bại
            die("Kết nối CSDL thất bại: " . htmlspecialchars($e->getMessage()));
        }

        if ($conn->connect_errno) {
            die("Kết nối CSDL thất bại: " . htmlspecialchars($conn->connect_error));
        }

        $conn->set_charset("utf8mb4");

        return $conn;
    }
}
