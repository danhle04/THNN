<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Giả lập đã đăng nhập
$_SESSION['username'] = "danhle04";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1f2937, #111827);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-custom {
            width: 600px;
            border-radius: 12px;
        }

        .btn {
            padding: 12px;
            font-weight: 500;
        }
    </style>
</head>
<body>

<div class="card shadow-lg card-custom">
    <div class="card-body p-4">

        <h3 class="mb-4">
            Xin chào, <strong><?php echo $_SESSION['username']; ?></strong> 👋
        </h3>

        <div class="d-grid gap-3">
            <a href="quiz.php" class="btn btn-primary">
                Vào làm bài Quiz
            </a>

            <a href="logout.php" class="btn btn-danger">
                Đăng xuất
            </a>
        </div>

    </div>
</div>

</body>
</html>