<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION['registered_user'] = $_POST['username'];
    $_SESSION['registered_pass'] = $_POST['password'];
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Đăng ký</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(120deg,#0d6efd,#6610f2);}
.card{border-radius:15px;}
</style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width:400px;">
<h4 class="text-center">Đăng ký</h4>

<form method="POST">
<input type="text" name="username" class="form-control mb-3" placeholder="Tên đăng nhập" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Mật khẩu" required>
<button class="btn btn-primary w-100">Đăng ký</button>
</form>

<p class="mt-3 text-center">
Đã có tài khoản? <a href="login.php">Đăng nhập</a>
</p>
</div>

</body>
</html>