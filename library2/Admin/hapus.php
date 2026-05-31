<?php
include '../koneksi.php';

$id = $_GET['id'];
$hapus = mysqli_query($conn, "DELETE FROM peminjaman WHERE id_peminjaman = '$id'");

if ($hapus) {
    echo "<script>
        alert('Data berhasil dihapus');
        window.location.href = 'index.php?page=data_peminjaman';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data: " . mysqli_error($conn) . "');
        window.location.href = 'index.php?page=data_peminjaman';
    </script>";
}
?>