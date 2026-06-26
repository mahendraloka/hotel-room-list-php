<?php
error_reporting(0);
// session_start();
// if (!isset($_SESSION['username'])){
//     header("Location: login.php");
// }
// melakukan koneksi ke database
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM tamu ORDER BY id_tamu ASC");

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Tamu</title>
  <!-- Bootstrap CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <!-- Menubar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-primary">
    <a class="navbar-brand text-white" href="#">Hotel Indah</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item">
          <a class="nav-link text-white" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="kamar.php">Kamar</a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-white" href="tamu.php">Tamu</a>
        </li>
      </ul>
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="btn btn-light" href="login.php">Login</a>
        </li>
      </ul>
    </div>
  </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between mb-3">
            <h2>Daftar Tamu</h2>
            <button class="btn btn-primary" data-toggle="modal" data-target="#addRoomModal">Tambah Tamu</button>
        </div>
        <table class="table table-bordered">
            <thead class="thead-light">
            <tr>
                    <th>ID Tamu</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Kontak</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
                <?php
                while($data = mysqli_fetch_assoc($query)){
                ?>
                <tr>
                  <td><?= $data['id_tamu'];?></td>
                  <td><?= $data['nama'];?></td>
                  <td><?= $data['jenis_kelamin'];?></td>
                  <td><?= $data['kontak'];?></td>
                  <td><?= $data['tanggal'];?></td>
                  <td>
                    <a class="btn btn-warning btn-sm" href="edittamu.php?id_tamu=<?= $data['id_tamu']; ?>">Edit</a>
                    <a class="btn btn-danger btn-sm" href="hapusTamu.php?id_tamu=<?= $data['id_tamu']; ?>" 
                      onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?');">Hapus</a>
                  </td>
                </tr>
                <?php } ?>
        </table>
    </div>

    <!-- Modal Tambah Kamar -->
    <div class="modal fade" id="addRoomModal" tabindex="-1" role="dialog" aria-labelledby="addRoomModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addRoomModalLabel">Tambah Tamu</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="tamu.php">
                        <div class="form-group">
                            <label for="roomId">ID Tamu</label>
                            <input type="text" class="form-control" name="id_tamu" id="id_tamu" placeholder="Masukkan ID Tamu">
                        </div>
                        <div class="form-group">
                            <label for="roomType">Nama</label>
                            <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan Nama">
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
                            <label for="roomType">Kontak</label>
                            <input type="text" class="form-control" name="kontak" id="kontak" placeholder="Masukkan Kontak">
                        </div>
                        <div class="form-group">
                            <label for="roomType">Tanggal</label>
                            <input type="date" class="form-control" name="tanggal" id="tanggal" placeholder="Masukkan Tanggal">
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
include 'koneksi.php';
//ketika tombol ditekan maka data ditambahkan
if(isset($_POST['submit'])){
  $idTamu = $_POST['id_tamu'];
  $nama = $_POST['nama'];
  $jenis_kelamin = $_POST['jenis_kelamin'];
  $kontak = $_POST['kontak'];
  $tanggal = $_POST['tanggal'];
  
  $query2 = "INSERT INTO tamu(id_tamu, nama, jenis_kelamin, kontak, tanggal) VALUES ('$idTamu', '$nama', '$jenis_kelamin', $kontak, '$tanggal')";

  if (mysqli_query($conn, $query2)) {
    echo "<script type='text/javascript'>
            alert('Data berhasil ditambahkan');
          </script>";
  } else {
    echo "<script type='text/javascript'>
            alert('Data gagal ditambahkan');
          </script>";
  }
}

?>