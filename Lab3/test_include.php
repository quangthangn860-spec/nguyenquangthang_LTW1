<?php
// Trang thử nghiệm include / require / include_once / require_once
// Bỏ comment từng khối để quan sát kết quả.
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Test include</title></head>
<body style="font-family: sans-serif; margin: 2rem;">
<h2>Thử nghiệm các lệnh nhúng file</h2>

<h3>1. include - file tồn tại</h3>
<?php include __DIR__ . "/includes/header.php"; ?>
<p>Đã nhúng header.php</p>

<h3>2. include - file KHÔNG tồn tại</h3>
<?php include __DIR__ . "/includes/khong_ton_tai.php"; ?>
<p>=> Chỉ báo Warning, chương trình vẫn chạy tiếp.</p>

<h3>3. include_once - nhúng 2 lần cùng một file</h3>
<?php
include_once __DIR__ . "/functions/common.php";
include_once __DIR__ . "/functions/common.php"; // bị bỏ qua
echo "<p>=> Không lỗi, file chỉ được nhúng 1 lần.</p>";
?>

<h3>4. require_once - nhúng 2 lần cùng một file</h3>
<?php
require_once __DIR__ . "/functions/common.php"; // đã nhúng rồi nên bị bỏ qua
echo "<p>=> Không lỗi.</p>";
?>

<?php
// 5. include (không _once) nhúng lại file chứa hàm -> Fatal error: Cannot redeclare formatPrice()
// include __DIR__ . "/functions/common.php";

// 6. require - file KHÔNG tồn tại -> Fatal error, DỪNG chương trình ngay
// require __DIR__ . "/includes/khong_ton_tai.php";
// echo "Dòng này sẽ không được in ra";
?>
</body>
</html>
