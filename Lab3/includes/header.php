<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website PHP</title>

    <!-- Bootstrap CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- CSS thuần -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>
    <!-- header -->
    <header class="bg-dark text-white py-3">
        <div class="container d-flex align-items-center">
            <img src="assets/images/logo.svg" alt="Logo" height="40" class="me-3">
            <h1 class="h4 m-0">Website PHP</h1>
        </div>
    </header>

    <!-- navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">Trang chủ</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="index2.php">Sinh viên</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">Giới thiệu</a></li>
                    <li class="nav-item"><a class="nav-link" href="form-get.php">Form GET</a></li>
                    <li class="nav-item"><a class="nav-link" href="form-post.php">Form POST</a></li>
                </ul>
            </div>
        </div>
    </nav>
