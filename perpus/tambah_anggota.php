<?php
ob_start();
include 'koneksi.php';
include 'layout_header.php';

if (isset($_POST['simpan'])) {
    $nis          = $_POST['nis'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $email        = $_POST['email'];
    $no_telp      = $_POST['no_telp'];
    $alamat       = $_POST['alamat'];

    $insert = mysqli_query($koneksi, "INSERT INTO anggota (nis, nama_lengkap, email, no_telp, alamat) 
              VALUES ('$nis', '$nama_lengkap', '$email', '$no_telp', '$alamat')");

    if ($insert) {
        header("Location: tampil_anggota.php"); // Menggunakan header asli agar lebih cepat
        exit();
    }
}
?>

<div class="main-content">
    <div class="mb-4">
        <a href="tampil_anggota.php" class="text-decoration-none small text-muted"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <h4 class="fw-bold mt-2">Tambah Anggota</h4>
    </div>
    <div class="card card-modern p-4">
        <form action="" method="POST">
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label small fw-bold">NIS</label><input type="number" name="nis" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-bold">Nama</label><input type="text" name="nama_lengkap" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-bold">Email</label><input type="email" name="email" class="form-control" required></div>
                <div class="col-md-6"><label class="form-label small fw-bold">Telepon</label><input type="text" name="no_telp" class="form-control" required></div>
                <div class="col-12"><label class="form-label small fw-bold">Alamat</label><textarea name="alamat" class="form-control" rows="3" required></textarea></div>
                <div class="col-12 mt-3"><button type="submit" name="simpan" class="btn btn-primary px-4">Simpan Anggota</button></div>
            </div>
        </form>
    </div>
</div>
</body>
</html>
<?php ob_end_flush(); ?>