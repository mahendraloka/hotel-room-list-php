<?php

include 'koneksi.php';

// memeriksa apakah ID tamu telah diterima melalui GET
if (isset($_GET['id_tamu'])) {
    $id_tamu = $_GET['id_tamu'];

    // mengambil data tamu berdasarkan ID
    $query = mysqli_query($conn, "SELECT * FROM tamu WHERE id_tamu = '$id_tamu'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<script type='text/javascript'>
                alert('Data tidak ditemukan');
                document.location = 'tamu.php';
              </script>";
    }
} else {
    header("Location: tamu.php");
}

// jika submit ditekan maka proses update data dilakukan
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $kontak = $_POST['kontak'];
    $tanggal = $_POST['tanggal'];

    // update data ke dalam database
    $query2 = "UPDATE tamu SET nama= '$nama', jenis_kelamin= '$jenis_kelamin', kontak= '$kontak', tanggal= '$tanggal' WHERE id_tamu = '$id_tamu'";
    
    if (mysqli_query($conn, $query2)) {
        echo "<script type='text/javascript'>
                alert('Data berhasil diupdate');
                document.location = 'tamu.php';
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
    <title>Edit Data Tamu</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2 class="mb-4">Edit Data Tamu</h2>
        <form method="post" action="edittamu.php?id_tamu=<?= $id_tamu ?>">
            <div class="form-group">
                <label for="roomId">ID Tamu</label>
                <input type="text" class="form-control" name="id_tamu" id="id_tamu" value="<?= $data['id_tamu'] ?>" readonly>
            </div>
            <div class="form-group">
                <label for="roomPrice">Nama</label>
                <input type="text" class="form-control" name="nama" id="nama" value="<?= $data['nama'] ?>" placeholder="Masukkan Nama">
            </div>
            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="jenis_kelamin" id="jenis_kelamin_laki" value="laki-laki">
                    <label class="form-check-label" for="jenis_kelamin_laki">Laki-laki</label>
                </div>
                <div class="form-check">
                    <input type="radio" class="form-check-input" name="jenis_kelamin" id="jenis_kelamin_perempuan" value="perempuan">
                    <label class="form-check-label" for="jenis_kelamin_perempuan">Perempuan</label>
                </div>
            </div>
            <div class="form-group">
                <label>Kontak</label>
                <input type="text" class="form-control" name="kontak" id="kontak" value="<?= $data['kontak'] ?>" placeholder="Masukkan Kontak">
            </div>
            <div class="form-group">
                <label>Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal'] ?>" id="tanggal">
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
