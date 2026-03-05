<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != "admin") {
    header("location:login.php"); exit();
}
include 'koneksi.php';

$kategori_list = [];
$q = mysqli_query($koneksi, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
while ($k = mysqli_fetch_assoc($q)) $kategori_list[] = $k;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pesan = $_SESSION['pesan'] ?? null;
$pesan_type = $_SESSION['pesan_type'] ?? 'error';
unset($_SESSION['pesan'], $_SESSION['pesan_type']);

include 'layout_header.php';
?>

<main class="main-content">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">

            <a href="tampil_buku.php" class="back-link mb-4 d-inline-flex align-items-center">
                <span class="back-arrow"><i class="bi bi-arrow-left"></i></span>
                Kembali ke Daftar Buku
            </a>

            <div class="form-page-header mb-5">
                <div class="form-icon"><i class="bi bi-book-half"></i></div>
                <h2 class="form-title">Tambah Buku Baru</h2>
                <p class="form-subtitle">Lengkapi informasi buku untuk ditambahkan ke koleksi perpustakaan</p>
            </div>

            <?php if ($pesan): ?>
            <div class="flash-msg flash-<?php echo $pesan_type; ?> mb-4">
                <i class="bi bi-<?php echo $pesan_type === 'success' ? 'check-circle-fill' : 'x-circle-fill'; ?> me-2"></i>
                <?php echo htmlspecialchars($pesan); ?>
            </div>
            <?php endif; ?>

            <div class="form-card">
                <form action="proses_buku.php" method="POST" id="formBuku" novalidate>
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="aksi_tambah" value="1">

                    <div class="field-group mb-4">
                        <label class="field-label">Judul Buku <span class="text-danger">*</span></label>
                        <div class="input-wrap">
                            <span class="input-prefix"><i class="bi bi-book"></i></span>
                            <input type="text" name="judul" class="field-input" placeholder="Masukkan judul buku..." required>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="field-label">Penulis <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <span class="input-prefix"><i class="bi bi-person"></i></span>
                                <input type="text" name="penulis" class="field-input" placeholder="Nama penulis..." required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="field-label">Penerbit</label>
                            <div class="input-wrap">
                                <span class="input-prefix"><i class="bi bi-building"></i></span>
                                <input type="text" name="penerbit" class="field-input" placeholder="Nama penerbit...">
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-5">
                        <div class="col-md-8">
                            <label class="field-label">Kategori <span class="text-danger">*</span></label>
                            <div class="input-wrap">
                                <span class="input-prefix"><i class="bi bi-tag"></i></span>
                                <select name="id_kategori" class="field-input field-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori_list as $k): ?>
                                        <option value="<?php echo $k['id_kategori']; ?>"><?php echo htmlspecialchars($k['nama_kategori']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="field-label">Stok</label>
                            <div class="input-wrap">
                                <span class="input-prefix"><i class="bi bi-stack"></i></span>
                                <input type="number" name="stok" class="field-input" value="1" min="0">
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="tampil_buku.php" class="btn-secondary-action">
                            <i class="bi bi-x-lg me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn-primary-action" id="submitBtn">
                            <span class="btn-inner"><i class="bi bi-check-lg me-2"></i>Simpan Buku</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<style>
.back-link { text-decoration: none; color: #64748b; font-size: 0.875rem; font-weight: 500; gap: 10px; transition: color 0.15s; }
.back-link:hover { color: #3b82f6; }
.back-arrow { width: 32px; height: 32px; border-radius: 10px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; transition: background 0.15s; }
.back-link:hover .back-arrow { background: #dbeafe; color: #3b82f6; }
.form-page-header { text-align: center; }
.form-icon { width: 72px; height: 72px; border-radius: 22px; background: linear-gradient(135deg, #3b82f6, #6366f1); color: white; font-size: 1.8rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; box-shadow: 0 8px 24px rgba(99,102,241,0.35); }
.form-title { font-size: 1.6rem; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
.form-subtitle { color: #94a3b8; font-size: 0.875rem; line-height: 1.6; }
.form-card { background: white; border-radius: 24px; border: 1px solid #f1f5f9; box-shadow: 0 4px 32px rgba(0,0,0,0.07); padding: 36px 32px; animation: fadeUp 0.4s ease; }
.field-label { display: block; font-weight: 700; font-size: 0.875rem; color: #334155; margin-bottom: 10px; }
.input-wrap { display: flex; align-items: center; border: 2px solid #e2e8f0; border-radius: 14px; overflow: hidden; transition: border-color 0.2s, box-shadow 0.2s; background: white; }
.input-wrap:focus-within { border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59,130,246,0.12); }
.input-prefix { padding: 0 14px; color: #94a3b8; font-size: 1rem; flex-shrink: 0; }
.input-wrap:focus-within .input-prefix { color: #3b82f6; }
.field-input { flex: 1; border: none; outline: none; padding: 14px 8px; font-size: 0.95rem; color: #0f172a; background: transparent; }
.field-input::placeholder { color: #cbd5e1; }
.field-select { appearance: none; cursor: pointer; }
.flash-msg { display: flex; align-items: center; padding: 14px 18px; border-radius: 14px; font-weight: 500; font-size: 0.9rem; }
.flash-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.flash-error   { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
.form-actions { display: flex; gap: 12px; }
.btn-secondary-action { flex: 0 0 auto; display: inline-flex; align-items: center; padding: 13px 20px; border-radius: 14px; background: #f1f5f9; color: #475569; font-weight: 600; font-size: 0.875rem; text-decoration: none; transition: all 0.15s; }
.btn-secondary-action:hover { background: #e2e8f0; color: #334155; }
.btn-primary-action { flex: 1; padding: 13px 24px; border-radius: 14px; background: linear-gradient(135deg, #3b82f6, #6366f1); color: white; font-weight: 700; font-size: 0.9rem; border: none; cursor: pointer; box-shadow: 0 4px 14px rgba(99,102,241,0.35); transition: all 0.2s ease; }
.btn-primary-action:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(99,102,241,0.45); }
.btn-primary-action:active { transform: scale(0.98); }
.btn-primary-action:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
.btn-inner { display: flex; align-items: center; justify-content: center; }
@keyframes fadeUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
</style>

<script>
document.getElementById('formBuku').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.querySelector('.btn-inner').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
});
</script>

<?php include 'layout_footer.php'; ?>