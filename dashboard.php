<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

<div class="container text-center">
    <?php if (isset($_SESSION['user_id'])): ?>
        <div class="alert alert-success">
            <h2>Selamat datang, <?= $_SESSION['nama']; ?></h2>
        </div>
        <p>Anda berhasil masuk ke sistem.</p>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    <?php else: ?>
        <div class="alert alert-warning">
            <h2>Anda belum login</h2>
            <p>Silahkan login terlebih dahulu untuk mengakses halaman ini.</p>
            <a href="login.php" class="btn btn-primary">Ke Halaman Login</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>