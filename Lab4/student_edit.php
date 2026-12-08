<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/validation.php";

$pageTitle = "Sửa sinh viên";

// Nhận id từ URL
$id = filter_var($_GET["id"] ?? '', FILTER_VALIDATE_INT);
if ($id === false) {
    header("Location: student_index.php");
    exit;
}

$studentDAO = new StudentDAO();
$student = $studentDAO->getById($id);   // null nếu không tồn tại

$errors  = [];
$message = "";
$values  = [];

if ($student !== null) {
    // Hiển thị thông tin hiện tại lên Form
    $values = [
        'studentCode' => $student->studentCode,
        'fullName'    => $student->fullName,
        'phone'       => $student->phone ?? '',
        'gender'      => $student->gender,
    ];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Validation (bỏ qua chính sinh viên này khi kiểm tra trùng mã); giữ lại dữ liệu đã nhập
        [$errors, $values] = validateStudentInput($_POST, $studentDAO, $id);

        if (count($errors) === 0) {
            $student->studentCode = $values['studentCode'];
            $student->fullName    = $values['fullName'];
            $student->phone       = $values['phone'] === '' ? null : $values['phone'];
            $student->gender      = $values['gender'];

            try {
                if ($studentDAO->update($student)) {
                    header("Location: student_index.php?msg=updated");
                    exit;
                }
                $message = "Cập nhật sinh viên thất bại!";
            } catch (mysqli_sql_exception $e) {
                $message = "Cập nhật sinh viên thất bại: " . $e->getMessage();
            }
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<div class="container my-5" style="max-width: 700px;">
    <h2>Sửa sinh viên</h2>

    <?php if ($student === null): ?>
        <div class="alert alert-warning">Không tìm thấy thông tin sinh viên!</div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    <?php else: ?>

        <?php if ($message !== ""): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Không có action: gửi về chính URL hiện tại (giữ nguyên ?id=...) -->
        <form method="post">
            <div class="mb-3">
                <label class="form-label" for="studentCode">Mã sinh viên</label>
                <input type="text" id="studentCode" name="studentCode" class="form-control" maxlength="20" value="<?= htmlspecialchars($values['studentCode']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="fullName">Họ và tên</label>
                <input type="text" id="fullName" name="fullName" class="form-control" maxlength="100" value="<?= htmlspecialchars($values['fullName']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label" for="phone">Số điện thoại</label>
                <input type="text" id="phone" name="phone" class="form-control" maxlength="20" value="<?= htmlspecialchars($values['phone']) ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Giới tính</label>
                <?php foreach (['Nam', 'Nữ'] as $g): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="gender_<?= $g ?>" value="<?= $g ?>" <?= $values['gender'] === $g ? 'checked' : '' ?>>
                        <label class="form-check-label" for="gender_<?= $g ?>"><?= $g ?></label>
                    </div>
                <?php endforeach; ?>
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
        </form>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
