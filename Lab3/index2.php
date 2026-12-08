<?php
$pageTitle = "Danh sách sinh viên";

require_once __DIR__ . "/classes/Student.php";

// Mảng chứa các đối tượng Student (đa dạng giới tính, năm sinh, điểm số)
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

require __DIR__ . "/includes/header.php";
?>

<!-- main -->
<main class="container my-5">
    <section class="mb-5">
        <h3 class="mb-3">Danh sách sinh viên</h3>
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
                    <?php
                    foreach ($students as $student) {
                        $student->showInfo();
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <p class="text-muted small">Học bổng: điểm trung bình từ 8.0 trở lên và không có môn nào dưới 6.5.</p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
