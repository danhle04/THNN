<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$score = 0;

if ($_POST['q1'] == "10") $score++;
if ($_POST['q2'] == "HN") $score++;
?>

<!DOCTYPE html>
<html>
<head>
<title>Kết quả</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-info">

<div class="container mt-5">
<div class="card p-4 shadow">
<h3>Kết quả của bạn</h3>
<p>Điểm: <strong><?= $score ?>/2</strong></p>

<a href="quiz.php" class="btn btn-primary">Làm lại</a>
<a href="logout.php" class="btn btn-danger">Đăng xuất</a>
</div>
</div>

</body>
</html>