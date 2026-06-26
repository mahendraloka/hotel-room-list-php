<?php
session_start();
// if (!isset($_SESSION['username'])){
//     header("Location: login.php");
    // exit(); // Pastikan untuk keluar dari skrip setelah mengarahkan pengguna ke halaman login
// }


include 'koneksi.php';
$id = $_GET['id_kamar'];
mysqli_query($conn, "DELETE FROM kamar WHERE id_kamar = '$id'");
header("location: kamar.php");
?>