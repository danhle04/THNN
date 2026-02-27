<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Quiz</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow">
<h4>Bài kiểm tra</h4>

<form action="result.php" method="POST">

<p>1. 5 + 5 = ?</p>
<input type="radio" name="q1" value="10"> 10<br>
<input type="radio" name="q1" value="8"> 8<br>

<p class="mt-3">2. Thủ đô Việt Nam?</p>
<input type="radio" name="q2" value="HN"> Hà Nội<br>
<input type="radio" name="q2" value="HCM"> TP.HCM<br>

<button class="btn btn-success mt-4">Nộp bài</button>

</form>

</div>
</div>

</body>
</html>