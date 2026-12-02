<?php
$classes = ["WEB1" => "Lập trình Web 1", "DB1" => "Cơ sở dữ liệu", "JAVA" => "Lập trình Java"];
$errors = [];
$fullname = $age = $email = $gender = $mclass = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Nhận dữ liệu từ Form
    $fullname = trim($_POST['fullname'] ?? '');
    $age      = trim($_POST['age'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $gender   = $_POST['gender'] ?? '';
    $mclass   = $_POST['mclass'] ?? '';

    // Họ và tên: không trống, ít nhất 5 ký tự
    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    // Tuổi: số nguyên từ 18 đến 60
    if (filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 18, "max_range" => 60]]) === false) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }

    // Email: không trống, đúng định dạng
    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    // Giới tính: giá trị hợp lệ
    if (!in_array($gender, ["1", "2", "3"], true)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    // Lớp: giá trị hợp lệ
    if (!array_key_exists($mclass, $classes)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }
}

require __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
        <h2>Thông tin sinh viên (POST)</h2>

        <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'): ?>
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form action="form-post.php" method="post">
            <div class="mb-3">
                <label for="fullname">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname"
                    value="<?= htmlspecialchars($fullname) ?>" required>
            </div>
            <div class="mb-3">
                <label for="age">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age"
                    value="<?= htmlspecialchars($age) ?>" required>
            </div>
            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email"
                    value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="mb-3">
                <label class="d-block">Giới tính</label>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="g1" value="1" <?= $gender === "1" ? "checked" : "" ?> required>
                    <label class="form-check-label" for="g1">Nam</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="g2" value="2" <?= $gender === "2" ? "checked" : "" ?>>
                    <label class="form-check-label" for="g2">Nữ</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="gender" id="g3" value="3" <?= $gender === "3" ? "checked" : "" ?>>
                    <label class="form-check-label" for="g3">Khác</label>
                </div>
            </div>
            <div class="mb-3">
                <label for="mclass">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="">-- Chọn lớp --</option>
                    <?php foreach ($classes as $code => $name): ?>
                        <option value="<?= $code ?>" <?= $mclass === $code ? "selected" : "" ?>><?= $name ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </div>
        </form>
    </section>

    <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && count($errors) == 0): ?>
        <?php $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác"); ?>
        <div class="card mt-4 mx-auto" style="max-width: 500px;">
            <div class="card-header bg-success text-white">Thông tin đã nhập</div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr><th>Họ và tên</th><td><?= htmlspecialchars($fullname) ?></td></tr>
                    <tr><th>Tuổi</th><td><?= htmlspecialchars($age) ?></td></tr>
                    <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
                    <tr><th>Giới tính</th><td><?= $genderText ?></td></tr>
                    <tr><th>Lớp</th><td><?= htmlspecialchars($classes[$mclass]) ?></td></tr>
                </table>
            </div>
        </div>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
