<?php
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Student.php";

/**
 * StudentDAO (Data Access Object): làm việc với bảng students.
 */
class StudentDAO
{
    // kết nối
    private mysqli $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Chuyển một dòng dữ liệu thành đối tượng Student
    private function rowToStudent(array $row): Student
    {
        $student = new Student(
            $row["studentcode"],
            $row["fullname"],
            $row["phone"],
            $row["gender"]
        );
        $student->id        = (int) $row["id"];
        $student->createdAt = $row["created_at"];

        return $student;
    }

    // Lấy danh sách sinh viên
    public function getAll(): array
    {
        $sql = "SELECT * FROM students ORDER BY id DESC";
        $result = $this->conn->query($sql);

        $students = [];
        while ($row = $result->fetch_assoc()) {
            $students[] = $this->rowToStudent($row);
        }

        return $students;
    }

    // Lấy một sinh viên theo id (trả về null nếu không có)
    public function getById(int $id): ?Student
    {
        $sql = "SELECT * FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        return $row ? $this->rowToStudent($row) : null;
    }

    // Kiểm tra mã sinh viên đã tồn tại chưa (bỏ qua sinh viên có id = $excludeId khi sửa)
    public function existsByCode(string $studentCode, ?int $excludeId = null): bool
    {
        $excludeId = $excludeId ?? 0; // id bắt đầu từ 1 nên 0 không loại trừ ai
        $sql = "SELECT id FROM students WHERE studentcode = ? AND id <> ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $studentCode, $excludeId);
        $stmt->execute();

        return $stmt->get_result()->num_rows > 0;
    }

    // Thêm sinh viên
    public function insert(Student $student): bool
    {
        $sql = "INSERT INTO students (studentcode, fullname, phone, gender)
                VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssss",
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender
        );

        return $stmt->execute();
    }

    // Cập nhật sinh viên
    public function update(Student $student): bool
    {
        $sql = "UPDATE students
                SET studentcode = ?, fullname = ?, phone = ?, gender = ?
                WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssi",
            $student->studentCode,
            $student->fullName,
            $student->phone,
            $student->gender,
            $student->id
        );

        return $stmt->execute();
    }

    // Xóa sinh viên theo id
    public function delete(int $id): bool
    {
        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        return $stmt->execute() && $stmt->affected_rows > 0;
    }
}
