<?php
$pageTitle = "Trang chủ";
require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <section class="hero mb-5">
        <h2>Lab 4 - Kết nối và truy vấn cơ sở dữ liệu</h2>
        <p class="mb-3">Ứng dụng quản lý sinh viên sử dụng MySQLi (Object-Oriented), mô hình DAO, Prepared Statement và Bootstrap 5.</p>
        <a href="student_index.php" class="btn btn-primary">Vào danh sách sinh viên</a>
    </section>

    <section class="row g-4">
        <div class="col-md-3">
            <div class="card h-100"><div class="card-body">
                <h5 class="card-title">Xem</h5>
                <p class="card-text">Danh sách và chi tiết sinh viên (SELECT).</p>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card h-100"><div class="card-body">
                <h5 class="card-title">Thêm</h5>
                <p class="card-text">Thêm sinh viên mới có kiểm tra dữ liệu (INSERT).</p>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card h-100"><div class="card-body">
                <h5 class="card-title">Sửa</h5>
                <p class="card-text">Cập nhật thông tin sinh viên (UPDATE).</p>
            </div></div>
        </div>
        <div class="col-md-3">
            <div class="card h-100"><div class="card-body">
                <h5 class="card-title">Xóa</h5>
                <p class="card-text">Xóa sinh viên, có xác nhận và gửi bằng POST (DELETE).</p>
            </div></div>
        </div>
    </section>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>
