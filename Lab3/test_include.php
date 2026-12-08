<?php
$pageTitle = "Thử nghiệm include / require";

$cases = [
    'include_ok'         => 'include - file tồn tại',
    'include_missing'    => 'include - file KHÔNG tồn tại',
    'require_ok'         => 'require - file tồn tại',
    'require_missing'    => 'require - file KHÔNG tồn tại',
    'include_twice'      => 'include - nhúng 2 lần cùng 1 file',
    'include_once_twice' => 'include_once - nhúng 2 lần cùng 1 file',
    'require_twice'      => 'require - nhúng 2 lần cùng 1 file',
    'require_once_twice' => 'require_once - nhúng 2 lần cùng 1 file',
    'include_once_missing' => 'include_once - file KHÔNG tồn tại',
    'require_once_missing' => 'require_once - file KHÔNG tồn tại',
];

$case = $_GET['case'] ?? '';
$testFile = __DIR__ . "/includes/test_part.php";
$missingFile = __DIR__ . "/includes/khong_ton_tai.php";

require __DIR__ . "/includes/header.php";
?>

<main class="container my-5">
    <h3 class="mb-3">Thử nghiệm các lệnh nhúng file</h3>
    <p>Chọn một trường hợp bên dưới để chạy. (Cần bật <code>display_errors</code> để thấy Warning/Fatal error, mặc định XAMPP đã bật.)</p>

    <div class="list-group mb-4">
        <?php foreach ($cases as $key => $label): ?>
            <a class="list-group-item list-group-item-action <?= $case === $key ? 'active' : '' ?>" href="?case=<?= $key ?>"><?= htmlspecialchars($label) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (isset($cases[$case])): ?>
        <h5>Kết quả: <?= htmlspecialchars($cases[$case]) ?></h5>
        <div class="border rounded bg-white p-3">
            <div>Trước lệnh nhúng file.</div>
            <?php
            switch ($case) {
                case 'include_ok':
                    include $testFile;
                    break;
                case 'include_missing':
                    include $missingFile;
                    break;
                case 'require_ok':
                    require $testFile;
                    break;
                case 'require_missing':
                    require $missingFile;
                    break;
                case 'include_twice':
                    include $testFile;
                    include $testFile;
                    break;
                case 'include_once_twice':
                    include_once $testFile;
                    include_once $testFile;
                    break;
                case 'require_twice':
                    require $testFile;
                    require $testFile;
                    break;
                case 'require_once_twice':
                    require_once $testFile;
                    require_once $testFile;
                    break;
                case 'include_once_missing':
                    include_once $missingFile;
                    break;
                case 'require_once_missing':
                    require_once $missingFile;
                    break;
            }
            ?>
            <div>Sau lệnh nhúng file (dòng này KHÔNG xuất hiện nếu script bị dừng do Fatal error).</div>
        </div>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>
