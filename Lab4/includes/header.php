<?php
$pageTitle   = $pageTitle ?? 'Quản lý sinh viên';
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Website PHP</title>

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link href="assets/style.css" rel="stylesheet">
</head>

<body>
    <header class="site-header text-white py-3">
        <div class="container d-flex align-items-center gap-3">
            <img src="assets/images/logo.svg" alt="Logo Website PHP" class="site-logo">
            <div>
                <h1 class="site-title">Website PHP</h1>
                <p class="site-slogan">Lab 4 - Kết nối và truy vấn cơ sở dữ liệu MySQL</p>
            </div>
        </div>
    </header>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Website PHP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Trang chủ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'student_index.php' ? 'active' : '' ?>" href="student_index.php">Danh sách sinh viên</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $currentPage === 'student_add.php' ? 'active' : '' ?>" href="student_add.php">Thêm sinh viên</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
