<?php
session_start();
$error = "";

if (isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (
        isset($_SESSION['registered_user']) &&
        $_POST['username'] == $_SESSION['registered_user'] &&
        $_POST['password'] == $_SESSION['registered_pass']
    ) {
        $_SESSION['user'] = $_POST['username'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Sai tài khoản hoặc mật khẩu!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Đăng nhập</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(120deg,#198754,#20c997);}
.card{border-radius:15px;}
</style>
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

<div class="card p-4 shadow" style="width:400px;">
<h4 class="text-center">Đăng nhập</h4>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form method="POST">
<input type="text" name="username" class="form-control mb-3" placeholder="Tên đăng nhập" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Mật khẩu" required>
<button class="btn btn-success w-100">Đăng nhập</button>
</form>

<p class="mt-3 text-center">
Chưa có tài khoản? <a href="register.php">Đăng ký</a>
</p>
</div>

</body>
</html>