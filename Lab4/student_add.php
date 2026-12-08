<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/includes/validation.php";

$pageTitle = "Thêm sinh viên";

$studentDAO = new StudentDAO();
$errors  = [];
$message = "";
$values  = ['studentCode' => '', 'fullName' => '', 'phone' => '', 'gender' => 'Nam'];

// Xử lý dữ liệu nếu người dùng nhấn nút Lưu
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    [$errors, $values] = validateStudentInput($_POST, $studentDAO);

    if (count($errors) === 0) {
        $student = new Student(
            $values['studentCode'],
            $values['fullName'],
            $values['phone'] === '' ? null : $values['phone'],
            $values['gender']
        );

        try {
            if ($studentDAO->insert($student)) {
                header("Location: student_index.php?msg=added");
                exit;
            }
            $message = "Thêm sinh viên thất bại!";
        } catch (mysqli_sql_exception $e) {
            $message = "Thêm sinh viên thất bại: " . $e->getMessage();
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<div class="container my-5" style="max-width: 700px;">
    <h2>Thêm sinh viên</h2>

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

        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
