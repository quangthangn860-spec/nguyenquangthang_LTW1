<?php
$pageTitle = "Form POST";

require_once __DIR__ . "/functions/common.php";

$errors = [];

// Giá trị mặc định của Form (dùng để giữ lại dữ liệu sau khi gửi)
$fullname = '';
$age      = '';
$email    = '';
$gender   = '1';
$mclass   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nhận dữ liệu từ Form
    $fullname = getInput($_POST, 'fullname');
    $age      = getInput($_POST, 'age');
    $email    = getInput($_POST, 'email');
    $gender   = getInput($_POST, 'gender');
    $mclass   = getInput($_POST, 'mclass');

    // Kiểm tra họ và tên: không trống, ít nhất 5 ký tự
    if ($fullname === '') {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    // Kiểm tra tuổi: số nguyên từ 18 đến 60
    $ageValid = filter_var($age, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 18, 'max_range' => 60],
    ]);
    if ($age === '') {
        $errors[] = "Tuổi không được để trống.";
    } elseif ($ageValid === false) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }

    // Kiểm tra Email: không trống, đúng định dạng
    if ($email === '') {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    // Kiểm tra giới tính: phải là giá trị hợp lệ
    if (!isset(GENDER_MAP[$gender])) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    // Kiểm tra lớp: phải thuộc danh sách lớp
    if (!in_array($mclass, CLASS_LIST, true)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }
}

require __DIR__ . "/includes/header.php";
?>

<!-- main -->
<main class="container my-5">
    <section class="mb-5 shadow p-3 mx-auto" style="max-width: 500px;">
        <h2>Thông tin sinh viên</h2>
        <form action="form-post.php" method="post">
            <div class="mb-3">
                <label for="fullname">Họ và tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" value="<?= htmlspecialchars($fullname) ?>" required>
            </div>

            <div class="mb-3">
                <label for="age">Tuổi</label>
                <input type="number" class="form-control" id="age" name="age" value="<?= htmlspecialchars($age) ?>" required>
            </div>

            <div class="mb-3">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="mb-3 mt-3">
                <label>Giới tính: </label>
                <?php foreach (GENDER_MAP as $value => $text): ?>
                    <div class="form-check-inline">
                        <input type="radio" class="form-check-input" id="gender<?= $value ?>" name="gender" value="<?= $value ?>" <?= (string) $gender === (string) $value ? 'checked' : '' ?>>
                        <label class="form-check-label" for="gender<?= $value ?>"><?= $text ?></label>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mb-3">
                <label for="mclass">Lớp</label>
                <select class="form-select" id="mclass" name="mclass" required>
                    <option value="">-- Chọn lớp --</option>
                    <?php foreach (CLASS_LIST as $c): ?>
                        <option value="<?= $c ?>" <?= $mclass === $c ? 'selected' : '' ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="d-flex justify-content-center gap-3">
                <button type="submit" class="btn btn-primary">Gửi</button>
                <button type="reset" class="btn btn-secondary">Làm lại</button>
            </div>
        </form>
    </section>

    <!-- Hiển thị kết quả (bên dưới Form) -->
    <div class="mx-auto" style="max-width: 500px;">
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <?php if (count($errors) > 0): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php else: ?>
                <div class="card mt-4">
                    <div class="card-header bg-success text-white">Dữ liệu hợp lệ - Thông tin đã nhập</div>
                    <div class="card-body">
                        <table class="table table-bordered mb-0">
                            <tr>
                                <th>Họ và tên</th>
                                <td><?= htmlspecialchars($fullname) ?></td>
                            </tr>
                            <tr>
                                <th>Tuổi</th>
                                <td><?= htmlspecialchars($age) ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?= htmlspecialchars($email) ?></td>
                            </tr>
                            <tr>
                                <th>Giới tính</th>
                                <td><?= htmlspecialchars(GENDER_MAP[$gender]) ?></td>
                            </tr>
                            <tr>
                                <th>Lớp</th>
                                <td><?= htmlspecialchars($mclass) ?></td>
                            </tr>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
