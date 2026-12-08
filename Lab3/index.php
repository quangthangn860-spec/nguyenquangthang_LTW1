<?php
$pageTitle = "Trang chủ";

require_once __DIR__ . "/functions/common.php";

// Danh sách Laptop
$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15",      "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14",        "quantity" => 8,  "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 15",      "quantity" => 12, "price" => 14800000],
    ["id" => "LT004", "proname" => "Acer Aspire 5",         "quantity" => 9,  "price" => 13900000],
    ["id" => "LT005", "proname" => "Lenovo IdeaPad Slim 3", "quantity" => 15, "price" => 12500000],
    ["id" => "LT006", "proname" => "MSI Modern 14",         "quantity" => 6,  "price" => 15300000],
    ["id" => "LT007", "proname" => "Dell Vostro 3520",      "quantity" => 7,  "price" => 14100000],
    ["id" => "LT008", "proname" => "MacBook Air M1",        "quantity" => 5,  "price" => 18900000],
    ["id" => "LT009", "proname" => "LG Gram 14",            "quantity" => 4,  "price" => 24500000],
    ["id" => "LT010", "proname" => "Asus TUF Gaming F15",   "quantity" => 6,  "price" => 20700000],
];

// Danh sách Phụ kiện máy tính
$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331",      "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87",      "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe Sony WH-CH520",   "quantity" => 14, "price" => 1150000],
    ["id" => "PK004", "proname" => "Webcam Logitech C270",     "quantity" => 18, "price" => 540000],
    ["id" => "PK005", "proname" => "USB Kingston 64GB",        "quantity" => 50, "price" => 150000],
    ["id" => "PK006", "proname" => "Ổ cứng di động WD 1TB",    "quantity" => 12, "price" => 1650000],
    ["id" => "PK007", "proname" => "Balo laptop Targus",       "quantity" => 22, "price" => 480000],
    ["id" => "PK008", "proname" => "Đế tản nhiệt Cooler Master", "quantity" => 16, "price" => 390000],
    ["id" => "PK009", "proname" => "Hub chuyển đổi USB-C 7in1", "quantity" => 25, "price" => 420000],
    ["id" => "PK010", "proname" => "Lót chuột Razer cỡ lớn",   "quantity" => 40, "price" => 210000],
];

require __DIR__ . "/includes/header.php";
?>

<!-- main -->
<main class="container my-5">

    <section class="hero mb-5">
        <h2>Chào mừng đến với Website PHP</h2>
        <p class="mb-0">Đây là website thực hành môn Lập trình web 1: tổ chức mã nguồn với header/footer dùng chung, xây dựng Function, lập trình hướng đối tượng, xử lý Form bằng GET/POST và kiểm tra dữ liệu phía Server.</p>
    </section>

    <section class="mb-5">
        <?php showProductTable($products_C1, "Danh sách Laptop"); ?>
    </section>

    <section class="mb-5">
        <?php showProductTable($products_C2, "Danh sách Phụ kiện máy tính", "VNĐ", 2); ?>
    </section>

    <section class="mb-5">
        <h2>Về bài thực hành</h2>
        <p>Hai bảng sản phẩm ở trên được hiển thị bằng cùng một hàm <code>showProductTable()</code> nhưng với tham số khác nhau: bảng thứ nhất dùng định dạng mặc định (đ, không có số lẻ), bảng thứ hai dùng đơn vị VNĐ và 2 chữ số thập phân.</p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
