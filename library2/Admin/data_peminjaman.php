<?php
include '../koneksi.php';

// SESUAI DATABASE: gabungan relasi menggunakan Id_Anggota (I besar) dan id_buku (i kecil)
$query = mysqli_query(
    $conn,
    "SELECT peminjaman.*, anggota.Nama_Anggota, buku.Judul_Buku 
    FROM peminjaman 
    INNER JOIN anggota ON anggota.Id_Anggota = peminjaman.Id_Anggota
    INNER JOIN buku ON buku.id_buku = peminjaman.id_buku"
);
$no = 1;
?>

<h1 class="mt-4 ms-5 me-3">Data Peminjaman</h1>
<div class="breadcrumb mb-4 ms-5 me-3">
    <span class="breadcrumb-item active">Dashboard / Tampilkan Data Peminjaman</span>
</div>
<div class="card mb-4 ms-5 me-3">
    <div class="card-header">
        <i class="fas fa-table me-1"></i>
        Tabel Data Peminjaman Buku
    </div>
    <div class="card-body">
        <a href="index.php?page=input_peminjaman" class="btn btn-primary mb-3">
            <i class="fas fa-plus me-1"></i> Tambah Peminjaman
        </a>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Judul Buku</th>
                    <th>Tanggal Peminjaman</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($data = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $data['Nama_Anggota']; ?></td>
                    <td><?= $data['Judul_Buku']; ?></td>
                    <td><?= $data['Tanggal_Peminjaman']; ?></td>
                    <td>
                        <!-- SESUAI DATABASE: Menggunakan id_peminjaman (huruf kecil semua) -->
                        <a href="index.php?page=edit_peminjaman&id=<?= $data['id_peminjaman']; ?>" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="index.php?page=hapus&id=<?= $data['id_peminjaman']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                        <a href="index.php?page=kembali&id=<?= $data['id_peminjaman']; ?>" class="btn btn-info btn-sm"><i class="fas fa-undo"></i> Kembali
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>