# Lab 3 - Tổ chức mã nguồn, Function, OOP và xử lý Form trong PHP

## Câu B. Các lệnh nhúng file

| Lệnh | File tồn tại | File không tồn tại | Nhúng cùng file nhiều lần |
|---|---|---|---|
| `include` | Nhúng bình thường | Warning, **chương trình chạy tiếp** | Nhúng lại mỗi lần (hàm/class bị khai báo trùng sẽ gây Fatal error) |
| `require` | Nhúng bình thường | Fatal error, **dừng chương trình** | Nhúng lại mỗi lần (có thể gây lỗi khai báo trùng) |
| `include_once` | Nhúng bình thường | Warning, chạy tiếp | Chỉ nhúng 1 lần, các lần sau bị bỏ qua |
| `require_once` | Nhúng bình thường | Fatal error, dừng | Chỉ nhúng 1 lần, các lần sau bị bỏ qua |

**Nhận xét:** `require` dùng cho file bắt buộc (header, footer, cấu hình); `include` cho phần không quan trọng.
`*_once` dùng cho file chứa hàm/class để tránh lỗi khai báo trùng.

## Câu C. Function

- **Mục đích và lợi ích:** gom đoạn mã thực hiện một công việc để tái sử dụng, tránh lặp code, dễ đọc, dễ bảo trì.
- **Các loại Function đã dùng:** hàm có tham số và trả về giá trị (`formatPrice`, `getTotalQuantity`, `getTotalPrice`); hàm hiển thị không trả về (`showProductTable`, kiểu void); hàm có tham số mặc định.
- **Parameter và Argument:** Parameter là biến khai báo trong định nghĩa hàm (`$price`, `$currency`); Argument là giá trị thực tế truyền vào khi gọi hàm (`16500000`, `"VNĐ"`).
- **Hàm dùng tham số mặc định:** `formatPrice($price, $currency = "đ", $decimals = 0)` và `showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)`.
- **return và echo:** `return` trả giá trị về nơi gọi hàm để tiếp tục xử lý và kết thúc hàm; `echo` chỉ in nội dung ra màn hình, không trả giá trị.
- **Lợi ích khi đặt hàm chung trong file riêng:** mã gọn gọn, dùng lại ở nhiều trang, sửa một nơi áp dụng toàn bộ, dễ quản lý.

## Câu D. Class & Object

- **Function hay Class/Object?** Dùng Function cho xử lý độc lập, đơn giản. Dùng Class/Object khi cần mô hình hóa một thực thể có dữ liệu (thuộc tính) và hành vi (phương thức) đi cùng nhau, như sinh viên, sản phẩm.
- **`$this`:** tham chiếu đến chính đối tượng đang gọi phương thức, dùng để truy cập thuộc tính và phương thức của đối tượng đó trong lớp.
- **Toán tử `->`:** truy cập thuộc tính hoặc gọi phương thức của một đối tượng (`$student->getRank()`).
- **Lợi ích tái sử dụng Method:** tránh lặp code (`getRank()` gọi lại `getAverage()`), sửa một nơi áp dụng mọi nơi, giảm lỗi, mã dễ đọc và mở rộng.

## Câu F. GET và POST

- **Cách truyền:** GET gửi dữ liệu qua URL (Query String), POST gửi dữ liệu trong Request Body.
- **Vị trí dữ liệu:** GET nằm trên URL (hiển thị công khai, có giới hạn độ dài, lưu được bookmark); POST nằm trong Request Body (không hiện trên URL, xem được ở tab Payload của F12).
- **Khi nào dùng:** GET cho tìm kiếm, lọc, phân trang, dữ liệu không nhạy cảm. POST cho đăng nhập, đăng ký, thêm/sửa/xóa dữ liệu, dữ liệu nhạy cảm hoặc lớn.

## Câu G. Validation

Kiểm tra phía Server là bắt buộc vì người dùng có thể bỏ qua kiểm tra phía Client (ví dụ xóa thuộc tính `required` bằng F12). Form đã kiểm tra: họ tên (≥ 5 ký tự), tuổi (18-60), email, giới tính, lớp.
