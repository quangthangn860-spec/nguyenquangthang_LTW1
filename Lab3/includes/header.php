<?php
// Biến $pageTitle có thể được đặt trước khi nhúng file này
$pageTitle   = $pageTitle ?? 'Website PHP';
$currentPage = basename($_SERVER['SCRIPT_NAME']);

$navItems = [
    'index.php'          => 'Trang chủ',
    'index2.php'         => 'Sinh viên',
    'student-search.php' => 'Tìm kiếm',
    'about.php'          => 'Giới thiệu',
];

$formItems = [
    'form-get.php'  => 'Form GET',
    'form-post.php' => 'Form POST',
];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - Website PHP</title>

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- CSS thuần -->
    <link href="assets/style.css" rel="stylesheet">
</head>

<body>
    <!-- header: tên và logo website -->
    <header class="site-header text-white py-3">
        <div class="container d-flex align-items-center gap-3">
            <img src="assets/images/logo.svg" alt="Logo Website PHP" class="site-logo">
            <div>
                <h1 class="site-title">Website PHP</h1>
                <p class="site-slogan">Thực hành Lập trình web 1 - PHP &amp; MySQL</p>
            </div>
        </div>
    </header>

    <!-- navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="index.php">Website PHP</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <?php foreach ($navItems as $navFile => $navLabel): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === $navFile ? 'active' : '' ?>" href="<?= $navFile ?>"><?= $navLabel ?></a>
                        </li>
                    <?php endforeach; ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= array_key_exists($currentPage, $formItems) ? 'active' : '' ?>" href="#" id="formDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Biểu mẫu</a>
                        <ul class="dropdown-menu" aria-labelledby="formDropdown">
                            <?php foreach ($formItems as $formFile => $formLabel): ?>
                                <li><a class="dropdown-item <?= $currentPage === $formFile ? 'active' : '' ?>" href="<?= $formFile ?>"><?= $formLabel ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                </ul>

                <form class="d-flex" action="student-search.php" method="get">
                    <input class="form-control me-2" type="search" name="fullname" placeholder="Nhập tên sinh viên..." maxlength="50" aria-label="Tìm kiếm">
                    <button class="btn btn-outline-success" type="submit">Tìm</button>
                </form>
            </div>
        </div>
    </nav>
