<?php
/**
 * Các hàm và hằng số dùng chung cho toàn bộ Lab 3.
 */

// Danh sách lớp dùng cho các Form (form-get, form-post, student-search)
const CLASS_LIST = ['CNTT01', 'CNTT02', 'CNTT03', 'HTTT01'];

// Giá trị giới tính trong Form => nội dung hiển thị
const GENDER_MAP = ['1' => 'Nam', '2' => 'Nữ', '3' => 'Khác'];

/**
 * Định dạng tiền tệ.
 * Tham số mặc định: $currency = "đ", $decimals = 0
 *
 * @param float|int $price    Số tiền
 * @param string    $currency Đơn vị tiền tệ
 * @param int       $decimals Số chữ số thập phân
 * @return string
 */
function formatPrice($price, $currency = "đ", $decimals = 0)
{
    return number_format($price, $decimals, ",", ".") . " $currency";
}

/**
 * Tính tổng số lượng sản phẩm.
 *
 * @param array $products Mảng chứa danh sách sản phẩm.
 * @return int
 */
function getTotalQuantity($products)
{
    $total = 0;

    foreach ($products as $product) {
        $total += $product['quantity'];
    }

    return $total;
}

/**
 * Tính tổng giá nhập của tất cả sản phẩm (Số lượng x Giá nhập).
 *
 * @param array $products Mảng chứa danh sách sản phẩm.
 * @return int|float
 */
function getTotalPrice($products)
{
    $total = 0;

    foreach ($products as $product) {
        $total += $product['quantity'] * $product['price'];
    }

    return $total;
}

/**
 * Hiển thị danh sách sản phẩm theo dạng bảng.
 *
 * @param array  $products   Danh sách sản phẩm.
 * @param string $tableTitle Tiêu đề bảng.
 * @param string $currency   Đơn vị tiền tệ (mặc định "đ").
 * @param int    $decimals   Số chữ số thập phân (mặc định 0).
 * @return void
 */
function showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)
{
    echo "<h3 class='mt-4 mb-3'>" . htmlspecialchars($tableTitle) . "</h3>";
    echo "<div class='table-responsive'>";
    echo "<table class='table table-bordered table-hover table-striped align-middle'>";
    echo "
        <thead class='table-dark'>
            <tr>
                <th width='60'>STT</th>
                <th width='120'>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th width='120'>Số lượng</th>
                <th width='180' class='text-end'>Giá nhập</th>
                <th width='200' class='text-end'>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
    ";

    foreach ($products as $key => $product) {
        echo "<tr>";
        echo "<td>" . ($key + 1) . "</td>";
        echo "<td>" . htmlspecialchars($product['id']) . "</td>";
        echo "<td>" . htmlspecialchars($product['proname']) . "</td>";
        echo "<td class='text-center'>{$product['quantity']}</td>";
        echo "<td class='text-end'>" . formatPrice($product['price'], $currency, $decimals) . "</td>";
        // Tái sử dụng getTotalPrice() cho từng dòng (mảng chỉ gồm 1 sản phẩm)
        echo "<td class='text-end'>" . formatPrice(getTotalPrice([$product]), $currency, $decimals) . "</td>";
        echo "</tr>";
    }

    echo "
        </tbody>
        <tfoot class='table-warning fw-bold'>
            <tr>
                <td colspan='3' class='text-end'>Tổng cộng</td>
                <td class='text-center'>" . getTotalQuantity($products) . "</td>
                <td></td>
                <td class='text-end'>" . formatPrice(getTotalPrice($products), $currency, $decimals) . "</td>
            </tr>
        </tfoot>
    ";
    echo "</table></div>";
}

/**
 * Lấy một giá trị chuỗi từ $_GET / $_POST một cách an toàn.
 * Trả về chuỗi đã trim; trả về '' nếu không tồn tại hoặc không phải chuỗi
 * (ví dụ người dùng cố tình gửi fullname[]=...).
 *
 * @param array  $source $_GET hoặc $_POST
 * @param string $key    Tên trường
 * @return string
 */
function getInput($source, $key)
{
    $value = $source[$key] ?? '';

    return is_string($value) ? trim($value) : '';
}
