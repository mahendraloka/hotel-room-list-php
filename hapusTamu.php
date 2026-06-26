<?php
session_start();
// if (!isset($_SESSION['username'])){
//     header("Location: login.php");
//     exit(); // Pastikan untuk keluar dari skrip setelah mengarahkan pengguna ke halaman login
// }


include 'koneksi.php';
$id = $_GET['id_tamu'];
mysqli_query($conn, "DELETE FROM tamu WHERE id_tamu = '$id'");
header("location: tamu.php");
?>