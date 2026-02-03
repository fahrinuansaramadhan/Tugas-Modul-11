<?php
session_start();

// Menghapus semua session
session_destroy();

// Redirect kembali ke login.php
header("Location: login.php");
exit;
?>