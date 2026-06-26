<?php
session_start();

if (isset($_SESSION['status'])) {
    $username = $_SESSION['username'];
    $status = $_SESSION['status'];

    echo "<h1>Selamat datang, $username!</h1>";
    echo "<p>Status Anda: $status</p>";

    if ($status === 'Admin') {
        echo "<p>Ini adalah halaman khusus Administrator.</p>";
        echo "<a href='adminPage.php'>Ke halaman Administrator</a>";
    } elseif ($status === 'Tamu') {
        echo "<p>Ini adalah halaman khusus Member.</p>";
        echo "<a href='memberPage.php'>Ke halaman Member</a>";
    }
} else {
    echo "<h1>Anda belum login.</h1>";
    echo "<p>Silakan login terlebih dahulu <a href='login.php'>di sini</a>.</p>";
}
?>