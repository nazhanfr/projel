<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
}
?>

<h1>Dashboard Admin</h1>

<a href="produk/index.php">Produk</a><br>
<a href="kategori/index.php">Kategori</a><br>
<a href="../pages/kontak.php">Kontak</a><br>
<a href="logout.php">Logout</a>