<?php

include 'koneksi.php';

// memeriksa apakah ID kamar telah diterima melalui GET
if (isset($_GET['id_kamar'])) {
    $id_kamar = $_GET['id_kamar'];

    // mengambil data kamr berdasarkan ID
    $query = mysqli_query($conn, "SELECT * FROM kamar WHERE id_kamar = '$id_kamar'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script type='text/javascript'>
                alert('Data tidak ditemukan');
                document.location = 'kamar.php';
              </script>";
    }
} else {
    header("Location: kamar.php");
}

// jika submit ditekan maka proses update data dilakukan
if (isset($_POST['submit'])) {
    $jenis = $_POST["jenis"];
    $harga = $_POST["harga"];

    // update data ke dalam database
    $query2 = "UPDATE kamar SET harga = '$harga' WHERE id_kamar = '$id_kamar'";
    
    if (mysqli_query($conn, $query2)) {
        echo "<script type='text/javascript'>
                alert('Data berhasil diupdate');
                document.location = 'kamar.php';
              </script>";
    } else {
        echo "<script type='text/javascript'>
                alert('Data gagal diupdate');
              </script>";
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Kamar</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Edit Data Kamar</h2>
        <form method="post" action="editkamar.php?id_kamar=<?= $id_kamar ?>">
            <div class="form-group">
                <label for="roomId">ID Kamar</label>
                <input type="text" class="form-control" name="id_kamar" id="id_kamar" value="<?= $data['id_kamar'] ?>" readonly>
            </div>
            <div class="form-group">
                <label for="roomType">Jenis Kamar</label>
                <input type="text" class="form-control" name="jenis" id="jenis" value="<?= $data['jenis'] ?>" readonly>
            </div>
            <div class="form-group">
                <label for="roomPrice">Harga Kamar</label>
                <input type="text" class="form-control" name="harga" id="harga" placeholder="Masukkan Harga Kamar">
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
