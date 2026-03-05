<?php
ob_start(); // Mencegah error 'Headers already sent'
include 'koneksi.php';
include 'layout_header.php';

// 1. Ambil ID dari URL
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM anggota WHERE id_anggota = '$id'");
$data = mysqli_fetch_array($query);

// 2. Jika tombol Simpan ditekan
if (isset($_POST['update'])) {
    $nis          = $_POST['nis'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $email        = $_POST['email'];
    $no_telp      = $_POST['no_telp'];
    $alamat       = $_POST['alamat'];

    $update = mysqli_query($koneksi, "UPDATE anggota SET 
              nis = '$nis', 
              nama_lengkap = '$nama_lengkap', 
              email = '$email', 
              no_telp = '$no_telp', 
              alamat = '$alamat' 
              WHERE id_anggota = '$id'");

    if ($update) {
        echo "<script>alert('Data anggota berhasil diperbarui!'); window.location='tampil_anggota.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data.');</script>";
    }
}
?>

<div class="main-content">
    <div class="mb-4">
        <a href="tampil_anggota.php" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <h4 class="fw-bold mt-2">Edit Data Anggota</h4>
        <p class="text-muted small">ID Anggota: #<?php echo $data['id_anggota']; ?></p>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card card-modern border-0 p-3">
                <div class="card-body">
                    <form action="" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">NIS</label>
                                <input type="number" name="nis" class="form-control" 
                                       value="<?php echo $data['nis']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" 
                                       value="<?php echo $data['nama_lengkap']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" 
                                       value="<?php echo $data['email']; ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Nomor Telepon</label>
                                <input type="text" name="no_telp" class="form-control" 
                                       value="<?php echo $data['no_telp']; ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="3" required><?php echo $data['alamat']; ?></textarea>
                            </div>
                            <div class="col-12 mt-4 text-end">
                                <a href="tampil_anggota.php" class="btn btn-light px-4 me-2">Batal</a>
                                <button type="submit" name="update" class="btn btn-primary px-4">
                                    <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
<?php 
ob_end_flush(); 
?>