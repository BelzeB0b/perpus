<?php
ob_start(); // Memulai buffer agar tidak ada output yang bocor duluan
include 'koneksi.php';
include 'layout_header.php';
?>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Data Anggota</h4>
            <p class="text-muted small">Daftar seluruh anggota perpustakaan</p>
        </div>
        <a href="tambah_anggota.php" class="btn btn-primary px-4 py-2" style="border-radius: 10px;">
            <i class="bi bi-plus-lg me-2"></i>Tambah Anggota
        </a>
    </div>

    <div class="card card-modern">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4 py-3 text-uppercase small fw-bold" style="width: 50px;">No</th>
                            <th class="py-3 text-uppercase small fw-bold">NIS</th>
                            <th class="py-3 text-uppercase small fw-bold">Nama Lengkap</th>
                            <th class="py-3 text-uppercase small fw-bold">Kontak</th>
                            <th class="pe-4 py-3 text-center text-uppercase small fw-bold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT * FROM anggota ORDER BY id_anggota DESC");
                        $no = 1;
                        while ($data = mysqli_fetch_array($query)) {
                        ?>
                        <tr>
                            <td class="ps-4"><?php echo $no++; ?></td>
                            <td><span class="badge bg-secondary-subtle text-secondary fw-semibold"><?php echo $data['nis']; ?></span></td>
                            <td class="fw-bold"><?php echo $data['nama_lengkap']; ?></td>
                            <td>
                                <div class="small"><i class="bi bi-envelope me-1 text-primary"></i><?php echo $data['email']; ?></div>
                                <div class="small text-muted"><i class="bi bi-telephone me-1"></i><?php echo $data['no_telp']; ?></div>
                            </td>
                            <td class="pe-4 text-center">
                                <a href="edit_anggota.php?id=<?php echo $data['id_anggota']; ?>" class="btn btn-sm btn-light text-primary me-1"><i class="bi bi-pencil-square"></i></a>
                                <a href="hapus_anggota.php?id=<?php echo $data['id_anggota']; ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Yakin ingin menghapus?')"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
<?php ob_end_flush(); ?>