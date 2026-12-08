// Hộp thoại xác nhận trước khi xóa sinh viên (Câu G)
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('form.js-confirm-delete').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            var name = form.getAttribute('data-name') || 'sinh viên này';
            if (!confirm('Bạn có chắc chắn muốn xóa "' + name + '" không?')) {
                event.preventDefault();
            }
        });
    });
});
