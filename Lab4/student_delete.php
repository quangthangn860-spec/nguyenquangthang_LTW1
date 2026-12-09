<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$pageTitle = "Xóa sinh viên";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: student_index.php");
    exit;
}

$studentDAO = new StudentDAO();
$error = "";

$id = filter_var($_POST["id"] ?? '', FILTER_VALIDATE_INT);

if ($id === false) {
    $error = "Mã sinh viên (id) không hợp lệ.";
} elseif ($studentDAO->getById($id) === null) {
    $error = "Không tìm thấy sinh viên cần xóa.";
} else {
    try {
        if ($studentDAO->delete($id)) {
            header("Location: student_index.php?msg=deleted");
            exit;
        }
        $error = "Xóa sinh viên thất bại!";
    } catch (mysqli_sql_exception $e) {
        $error = "Xóa sinh viên thất bại: " . $e->getMessage();
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <a href="student_index.php" class="btn btn-secondary">Quay lại danh sách</a>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
