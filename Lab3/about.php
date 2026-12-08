<?php
$pageTitle = "Giới thiệu";
require __DIR__ . "/includes/header.php";
?>

<!-- main -->
<main class="container my-5">
    <section class="hero mb-5">
        <h2>Giới thiệu website</h2>
        <p class="mb-0">Website PHP là sản phẩm thực hành của môn Lập trình web 1 (PHP &amp; MySQL). Trang này dùng chung <code>header.php</code> và <code>footer.php</code> với các trang còn lại, nên khi sửa header/footer thì toàn bộ website được cập nhật theo.</p>
    </section>

    <section class="row g-4">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Tái sử dụng giao diện</h5>
                    <p class="card-text">Header, navbar và footer được tách riêng thành các file trong thư mục <code>includes</code>.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Function &amp; OOP</h5>
                    <p class="card-text">Các hàm dùng chung nằm trong <code>functions/common.php</code>, lớp <code>Student</code> nằm trong <code>classes</code>.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title">Xử lý Form</h5>
                    <p class="card-text">Nhận dữ liệu bằng GET/POST, kiểm tra hợp lệ phía Server và tìm kiếm sinh viên.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
