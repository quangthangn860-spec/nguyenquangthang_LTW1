<?php
$pageTitle = "Tìm kiếm sinh viên";

require_once __DIR__ . "/functions/common.php";
require_once __DIR__ . "/classes/Student.php";

// Danh sách sinh viên (tối thiểu 10)
$students = [
    new Student("SV001", "Nguyễn Văn A", "Nam",  2005, 8.5, 9.0, 7.5, "CNTT01"),
    new Student("SV002", "Trần Thị B",   "Nữ",   2004, 9.0, 8.0, 9.5, "CNTT01"),
    new Student("SV003", "Lê Văn C",     "Nam",  2005, 7.5, 8.0, 8.5, "CNTT02"),
    new Student("SV004", "Phạm Thị D",   "Nữ",   2006, 6.5, 7.5, 8.0, "CNTT02"),
    new Student("SV005", "Hoàng Văn E",  "Nam",  2005, 8.0, 8.5, 9.0, "CNTT03"),
    new Student("SV006", "Võ Thị F",     "Nữ",   2003, 4.5, 5.0, 6.0, "HTTT01"),
    new Student("SV007", "Đặng Minh G",  "Nam",  2004, 9.5, 9.5, 10.0, "CNTT03"),
    new Student("SV008", "Bùi Thanh H",  "Khác", 2006, 5.5, 6.0, 5.0, "HTTT01"),
    new Student("SV009", "Ngô Thị I",    "Nữ",   2005, 7.0, 6.5, 7.5, "CNTT01"),
    new Student("SV010", "Đỗ Quốc K",    "Nam",  2002, 3.5, 4.0, 4.5, "HTTT01"),
    new Student("SV011", "Lý Mỹ L",      "Nữ",   2004, 8.5, 9.5, 9.0, "CNTT02"),
    new Student("SV012", "Mai Anh M",    "Khác", 2005, 7.5, 7.0, 8.0, "HTTT01"),
];

// Dùng GET: tìm kiếm không làm thay đổi dữ liệu, URL có thể lưu/chia sẻ lại được
$errors   = [];
$results  = [];
$fullname = getInput($_GET, 'fullname');
$gender   = getInput($_GET, 'gender');   // '' = tất cả
$mclass   = getInput($_GET, 'mclass');   // '' = tất cả

$searched = isset($_GET['fullname']) || isset($_GET['gender']) || isset($_GET['mclass']);

if ($searched) {
    // Kiểm tra dữ liệu đầu vào
    if (mb_strlen($fullname) > 50) {
        $errors[] = "Họ tên tìm kiếm không được quá 50 ký tự.";
    }
    if ($gender !== '' && !isset(GENDER_MAP[$gender])) {
        $errors[] = "Giới tính không hợp lệ.";
    }
    if ($mclass !== '' && !in_array($mclass, CLASS_LIST, true)) {
        $errors[] = "Lớp không hợp lệ.";
    }

    // Lọc theo một hoặc nhiều điều kiện
    if (count($errors) === 0) {
        foreach ($students as $student) {
            if ($fullname !== '' && mb_stripos($student->fullName, $fullname) === false) {
                continue;
            }
            if ($gender !== '' && $student->gender !== GENDER_MAP[$gender]) {
                continue;
            }
            if ($mclass !== '' && $student->className !== $mclass) {
                continue;
            }
            $results[] = $student;
        }
    }
}

require __DIR__ . "/includes/header.php";
?>

<!-- main -->
<main class="container my-5">
    <section class="mb-4 shadow p-3">
        <h3 class="mb-3">Tìm kiếm sinh viên</h3>
        <form action="student-search.php" method="get" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="fullname" class="form-label">Họ tên</label>
                <input type="text" class="form-control" id="fullname" name="fullname" maxlength="50" placeholder="Nhập một phần họ tên" value="<?= htmlspecialchars($fullname) ?>">
            </div>

            <div class="col-md-3">
                <label for="gender" class="form-label">Giới tính</label>
                <select class="form-select" id="gender" name="gender">
                    <option value="">Tất cả</option>
                    <?php foreach (GENDER_MAP as $value => $text): ?>
                        <option value="<?= $value ?>" <?= $gender === (string) $value ? 'selected' : '' ?>><?= $text ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-3">
                <label for="mclass" class="form-label">Lớp</label>
                <select class="form-select" id="mclass" name="mclass">
                    <option value="">Tất cả</option>
                    <?php foreach (CLASS_LIST as $c): ?>
                        <option value="<?= $c ?>" <?= $mclass === $c ? 'selected' : '' ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Tìm</button>
                <a href="student-search.php" class="btn btn-secondary">Xóa lọc</a>
            </div>
        </form>
    </section>

    <?php if ($searched): ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif (count($results) === 0): ?>
            <div class="alert alert-warning">Không tìm thấy sinh viên phù hợp với điều kiện tìm kiếm.</div>
        <?php else: ?>
            <div class="alert alert-info">Tìm thấy <strong><?= count($results) ?></strong> sinh viên.</div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Mã SV</th>
                            <th>Họ tên</th>
                            <th>Giới tính</th>
                            <th>Lớp</th>
                            <th>Năm sinh</th>
                            <th>HTML</th>
                            <th>CSS</th>
                            <th>PHP</th>
                            <th>Tổng điểm</th>
                            <th>Tuổi</th>
                            <th>Xếp loại</th>
                            <th>Học bổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $student) {
                            $student->showInfo();
                        } ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    <?php else: ?>
        <div class="alert alert-secondary">Nhập điều kiện (một hoặc nhiều) rồi nhấn <strong>Tìm</strong>. Để trống tất cả để xem toàn bộ danh sách.</div>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
