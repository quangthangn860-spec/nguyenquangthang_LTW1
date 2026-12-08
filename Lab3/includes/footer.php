<?php
// Thông tin sinh viên thực hiện (sửa lại cho đúng thông tin của bạn)
$studentInfo = [
    'name'  => 'Nguyễn Quang Thắng',
    'id'    => 'MSSV: ........',
    'email' => 'Email: ........@example.com',
];
?>
    <!-- footer -->
    <footer class="bg-dark text-white pt-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold">Website PHP</h6>
                    <p class="small mb-0">Website thực hành môn PHP, sử dụng Bootstrap 5 và kỹ thuật nhúng file với include, require.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold">Liên kết</h6>
                    <ul class="list-unstyled small mb-0">
                        <li><a class="text-white" href="index.php">Trang chủ</a></li>
                        <li><a class="text-white" href="index2.php">Danh sách sinh viên</a></li>
                        <li><a class="text-white" href="student-search.php">Tìm kiếm sinh viên</a></li>
                        <li><a class="text-white" href="about.php">Giới thiệu</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h6 class="fw-bold">Thông tin sinh viên</h6>
                    <p class="small mb-1">Họ tên: <?= htmlspecialchars($studentInfo['name']) ?></p>
                    <p class="small mb-1"><?= htmlspecialchars($studentInfo['id']) ?></p>
                    <p class="small mb-0"><?= htmlspecialchars($studentInfo['email']) ?></p>
                </div>
            </div>
            <hr class="border-secondary">
            <p class="text-center small pb-3 mb-0">&copy; <?= date('Y') ?> Website PHP. All Rights Reserved.</p>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>

</html>
