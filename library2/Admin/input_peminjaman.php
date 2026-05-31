<?php
include '../koneksi.php';

$query_anggota = "SELECT * FROM anggota";
$result_anggota = mysqli_query($conn, $query_anggota);

$query_buku = "SELECT * FROM buku";
$result_buku = mysqli_query($conn, $query_buku);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_anggota = $_POST['id_anggota'];
    $id_buku = $_POST['id_buku'];
    $tanggal_peminjaman = $_POST['tanggal_peminjaman'];
    // Nama input form tidak harus sama dengan nama kolom tabel.
    // SESUAI DATABASE: Id_Anggota (I besar), id_buku (huruf kecil), Tanggal_Peminjaman, Tanggal_Pengembalian
    $insert_query = "INSERT INTO peminjaman (Id_Anggota, id_buku, Tanggal_Peminjaman) 
                     VALUES ('$id_anggota', '$id_buku', '$tanggal_peminjaman')";
    $result = mysqli_query($conn, $insert_query);

    if ($result) {
        echo "<script>
        alert('Data Berhasil Ditambahkan');
        window.location.href = 'index.php?page=data_peminjaman';
        </script>";
    } else {
        echo "<script>
        alert('Data gagal Ditambahkan: " . mysqli_error($conn) . "');
        </script>";
    }
}
?>

<h1 class="mt-4 ms-5 me-3"><center>Form Input Peminjaman Buku Perpustakaan</center></h1>
<br>
<div class="card mb-4 ms-5 me-3">
    <div class="card-header">
        <i class="fas fa-plus me-1"></i>
        Form Input Data Peminjaman Buku Perpustakaan 
    </div>
    <div class="card-body">
        <form method="post" action="">
            <div class="form-floating mb-3">
                <select class="form-select" name="id_anggota" required>
                    <option value="">Pilih Anggota</option>
                    <?php while($row_anggota = mysqli_fetch_array($result_anggota)) { ?>
                        <!-- Sesuaikan jika di tabel anggota kolom id-nya menggunakan huruf kecil/besar -->
                        <option value="<?= $row_anggota['Id_Anggota'] ?? $row_anggota['Id_Anggota']; ?>"><?= $row_anggota['Nama_Anggota']; ?></option>
                    <?php } ?>
                </select>
                <label>Nama Anggota</label>
            </div>
            <div class="form-floating mb-3">
                <select class="form-select" name="id_buku" required>
                    <option value="">Pilih Judul Buku</option>
                    <?php while($row_buku = mysqli_fetch_array($result_buku)) { ?>
                        <!-- Sesuaikan jika di tabel buku kolom id-nya menggunakan huruf kecil/besar -->
                        <option value="<?= $row_buku['id_buku'] ?? $row_buku['id_buku']; ?>"><?= $row_buku['Judul_Buku']; ?></option>
                    <?php } ?>
                </select>
                <label>Judul Buku</label>
            </div>
            <div class="form-floating mb-3">
                <input class="form-control" type="date" name="tanggal_peminjaman" required>
                <label>Tanggal Peminjaman</label>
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