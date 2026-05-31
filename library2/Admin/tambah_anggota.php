<?php
include '../koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_anggota = $_POST['nama_anggota'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];


   $insert = mysqli_query($conn, "
    INSERT INTO anggota (Nama_Anggota, Email, Password, Alamat, Jenis_Kelamin) 
    VALUES ('$nama_anggota', '$email', '$password', '$alamat', '$jenis_kelamin')
");
    if ($insert) {
        echo "<script>
            alert('Data berhasil ditambahkan');
            window.location.href = 'index.php?page=tampil_anggota';
        </script>";
        exit;
    } else {
       $error_message = mysqli_real_escape_string($conn, mysqli_error($conn));
       echo "<script>
            alert('Gagal menambahkan data: $error_message');
            window.location.href = 'index.php?page=tambah_anggota.php';
       </script>";
       exit; 
    }
}
?>

<h1 class="mt-4 ms-5 me-3">Tambah Data Anggota</h1>
<div class="breadcrumb mb-4 ms-5 me-3">
    <span class="breadcrumb-item active">Dashboard / Tambah Data Anggota</span>
</div>
<div class="card mb-4 ms-5 me-3">
    <div class="card-header">
        <i class="fas fa-plus me-1"></i>
        Form Tambah Data Anggota Perpustakaan
    </div>
    <div class="card-body">
        <form method="post" action="tambah_anggota.php" enctype="multipart/form-data">
            <div class="form-floating mb-3">
                <input class="form-control" id="inputNama" type="text" placeholder="Masukkan Nama Lengkap" name="nama_anggota" required />
                <label for="inputNama">Nama Anggota</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputEmail" type="email" placeholder="name@example.com" name="email" required />
                <label for="inputEmail">Alamat Email</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputPassword" type="password" placeholder="Masukkan Password" name="password" required />
                <label for="inputPassword">Password</label>
            </div>
            <div class="form-floating mb-3">
                <textarea class="form-control" id="inputAlamat" placeholder="Masukkan Alamat" name="alamat" style="height: 100px" required></textarea>
                <label for="inputAlamat">Alamat</label>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Jenis Kelamin</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkL" value="Pria" required>
                <label class="form-check-label" for="jkL">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkP" value="Wanita" required>
                <label class="form-check-label" for="jkP">Perempuan</label>
            </div>
    </div>
            <div class="mt-4 mb-3">
                <div class="d-flex justify-content-between">
                    <input type="submit" class="btn btn-primary btn-block" value="Tambah Data">
                    <input type="reset" class="btn btn-danger btn-block" value="Reset Data">
                </div>
            </div>
        </form>
    </div>
</div>
