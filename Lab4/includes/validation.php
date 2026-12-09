<?php
require_once __DIR__ . "/../dao/StudentDAO.php";

/**
 * @return array [$errors, $values]
 */
function validateStudentInput(array $input, StudentDAO $dao, ?int $excludeId = null): array
{
    $get = function (string $key) use ($input): string {
        $value = $input[$key] ?? '';
        return is_string($value) ? trim($value) : '';
    };

    $values = [
        'studentCode' => $get('studentCode'),
        'fullName'    => $get('fullName'),
        'phone'       => $get('phone'),
        'gender'      => $get('gender'),
    ];
    $errors = [];

    if ($values['studentCode'] === '') {
        $errors[] = "Mã sinh viên không được để trống.";
    } elseif (!preg_match('/^[A-Za-z0-9_-]{3,20}$/', $values['studentCode'])) {
        $errors[] = "Mã sinh viên gồm 3-20 ký tự chữ, số, dấu gạch ngang hoặc gạch dưới.";
    } elseif ($dao->existsByCode($values['studentCode'], $excludeId)) {
        $errors[] = "Mã sinh viên đã tồn tại.";
    }

    if ($values['fullName'] === '') {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($values['fullName']) < 2 || mb_strlen($values['fullName']) > 100) {
        $errors[] = "Họ và tên phải từ 2 đến 100 ký tự.";
    }

    if ($values['phone'] !== '' && !preg_match('/^0\d{9,10}$/', $values['phone'])) {
        $errors[] = "Số điện thoại phải bắt đầu bằng 0 và gồm 10-11 chữ số.";
    }
    if (!in_array($values['gender'], ['Nam', 'Nữ'], true)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    return [$errors, $values];
}
