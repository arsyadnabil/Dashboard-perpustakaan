<?php
include '../koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM anggota WHERE Id_Anggota= '$id'");
$data = mysqli_fetch_assoc($query);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_anggota = $_POST['nama_anggota'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $alamat = $_POST['alamat'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    
   $update = mysqli_query($conn, "
    UPDATE anggota SET 
        Nama_Anggota = '$nama_anggota', 
        Email = '$email', 
        Password = '$password', 
        Alamat = '$alamat', 
        Jenis_Kelamin = '$jenis_kelamin' 
    WHERE Id_Anggota = '$id'
");

    if ($update) {
        echo "<script>
            alert('Data berhasil diubah');
            window.location.href = 'index.php?page=tampil_anggota';
        </script>";
        exit;
    } else {
        echo "<script>alert('Gagal mengubah data: " . mysqli_error($conn) . "');</script>";
    }
}
?>


<h1 class="mt-4 ms-5 me-3">Edit Data Anggota</h1>
<div class="breadcrumb mb-4 ms-5 me-3">
    <span class="breadcrumb-item active">Dashboard / Edit Data Anggota</span>
</div>
<div class="card mb-4 ms-5 me-3">
    <div class="card-header">
        <i class="fas fa-plus me-1"></i>
        Form Edit Data Anggota Perpustakaan
    </div>
    <div class="card-body">
        <form method="post" action="" enctype="multipart/form-data">
            <div class="form-floating mb-3">
                <input class="form-control" id="inputNama" type="text" placeholder="Masukkan Nama Lengkap" name="nama_anggota" value="<?= $data['Nama_Anggota']; ?>" required />
                <label for="inputNama">Nama Anggota</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputEmail" type="email" placeholder="name@example.com" name="email" value="<?= $data['Email']; ?>" required />
                <label for="inputEmail">Alamat Email</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" id="inputPassword" type="password" placeholder="Masukkan Password" name="password" value="<?= $data['Password']; ?>" required />
                <label for="inputPassword">Password</label>
            </div>
            <div class="form-floating mb-3">
                <textarea class="form-control" id="inputAlamat" placeholder="Masukkan Alamat" name="alamat" style="height: 100px" required><?= $data['Alamat']; ?></textarea>
                <label for="inputAlamat">Alamat</label>
            </div>
            <div class="mb-3">
                <label class="form-label d-block">Jenis Kelamin</label>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkL" value="Pria" <?= ($data['Jenis_Kelamin'] == 'Pria') ? 'checked' : ''; ?> required>
                <label class="form-check-label" for="jkL">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jkP" value="Wanita" <?= ($data['Jenis_Kelamin'] == 'Wanita') ? 'checked' : ''; ?> required>
                <label class="form-check-label" for="jkP">Perempuan</label>
            </div>
    </div>
            <div class="mt-4 mb-3">
                <div class="d-flex justify-content-between">
                    <input type="submit" class="btn btn-warning btn-block" value="Simpan Perubahan">
                    <a href="index.php?page=tampil_anggota" class="btn btn-secondary btn-block">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
