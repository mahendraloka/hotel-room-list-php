<?php
$conn = mysqli_connect('localhost', 'root', '', 'hotel');

if (!$conn){
    die("gagal terhubung dengan database: " .mysqli_connect_error());
}
?>