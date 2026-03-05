<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['level'] != "admin") {
    header("location:login.php"); exit();
}

$id = (int) ($_GET['id'] ?? 0);
if ($id <= 0) { header("location:tampil_kategori.php"); exit(); }

// Ambil data kategori
$stmt = mysqli_prepare($koneksi, "SELECT * FROM kategori WHERE id_kategori = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$kategori = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$kategori) {
    $_SESSION['pesan'] = "Kategori tidak ditemukan.";
    $_SESSION['pesan_type'] = "error";
    header("location:tampil_kategori.php"); exit();
}

include 'layout_header.php';
?>

<main class="main-content">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6 col-xl-5">

            <!-- Back Nav -->
            <a href="tampil_kategori.php" class="back-link mb-4 d-inline-flex align-items-center">
                <span class="back-arrow"><i class="bi bi-arrow-left"></i></span>
                Kembali ke Kategori
            </a>

            <!-- Header -->
            <div class="form-page-header mb-5">
                <div class="form-icon edit-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <h2 class="form-title">Edit Kategori</h2>
                <p class="form-subtitle">Perbarui nama kategori "<strong><?php echo htmlspecialchars($kategori['nama_kategori']); ?></strong>"</p>
            </div>

            <!-- Form Card -->
            <div class="form-card">
                <form action="proses_kategori.php" method="POST" id="formEdit" novalidate>
                    <input type="hidden" name="update" value="1">
                    <input type="hidden" name="id_kategori" value="<?php echo $id; ?>">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token'] = bin2hex(random_bytes(32)); ?>">

                    <div class="field-group mb-5">
                        <label class="field-label" for="nama_kategori">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <div class="input-wrap is-valid" id="inputWrap">
                            <span class="input-prefix"><i class="bi bi-tag"></i></span>
                            <input 
                                type="text" 
                                name="nama_kategori" 
                                id="nama_kategori"
                                class="field-input" 
                                value="<?php echo htmlspecialchars($kategori['nama_kategori']); ?>"
                                required minlength="2" maxlength="50"
                                oninput="handleInput(this)"
                                onblur="handleBlur(this)"
                                autofocus
                            >
                            <span class="input-check" id="inputCheck">
                                <i class="bi bi-check-circle-fill text-success"></i>
                            </span>
                        </div>
                        <div class="field-hint" id="fieldHint">
                            <span>Minimal 2 karakter, maksimal 50 karakter</span>
                            <span class="char-count" id="charCount"><?php echo strlen($kategori['nama_kategori']); ?>/50</span>
                        </div>
                    </div>

                    <!-- Info box -->
                    <div class="info-box mb-5">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Perubahan ini akan mempengaruhi semua buku yang menggunakan kategori ini.
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <a href="tampil_kategori.php" class="btn-secondary-action">
                            <i class="bi bi-x-lg me-2"></i>Batal
                        </a>
                        <button type="submit" class="btn-primary-action btn-edit" id="submitBtn">
                            <span class="btn-inner">
                                <i class="bi bi-check-lg me-2"></i>Simpan Perubahan
                            </span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</main>

<style>
.back-link { text-decoration:none; color:#64748b; font-size:0.875rem; font-weight:500; gap:10px; transition:color 0.15s; }
.back-link:hover { color:#3b82f6; }
.back-arrow { width:32px; height:32px; border-radius:10px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; font-size:0.85rem; transition:background 0.15s; }
.back-link:hover .back-arrow { background:#dbeafe; color:#3b82f6; }

.form-page-header { text-align:center; }
.form-icon { width:72px; height:72px; border-radius:22px; color:white; font-size:1.8rem; display:flex; align-items:center; justify-content:center; margin:0 auto 20px; }
.edit-icon { background:linear-gradient(135deg, #f59e0b, #d97706); box-shadow:0 8px 24px rgba(245,158,11,0.35); }
.form-title { font-size:1.6rem; font-weight:800; color:#0f172a; margin-bottom:8px; }
.form-subtitle { color:#94a3b8; font-size:0.875rem; }

.form-card { background:white; border-radius:24px; border:1px solid #f1f5f9; box-shadow:0 4px 32px rgba(0,0,0,0.07); padding:36px 32px; animation:fadeUp 0.4s ease; }

.field-label { display:block; font-weight:700; font-size:0.875rem; color:#334155; margin-bottom:10px; }
.input-wrap { display:flex; align-items:center; border:2px solid #e2e8f0; border-radius:14px; overflow:hidden; transition:border-color 0.2s, box-shadow 0.2s; background:white; }
.input-wrap:focus-within { border-color:#3b82f6; box-shadow:0 0 0 4px rgba(59,130,246,0.12); }
.input-wrap.has-error { border-color:#ef4444; box-shadow:0 0 0 4px rgba(239,68,68,0.1); }
.input-wrap.is-valid  { border-color:#10b981; box-shadow:0 0 0 4px rgba(16,185,129,0.1); }
.input-prefix { padding:0 14px; color:#94a3b8; font-size:1rem; flex-shrink:0; }
.input-wrap:focus-within .input-prefix { color:#f59e0b; }
.field-input { flex:1; border:none; outline:none; padding:14px 8px; font-size:0.95rem; color:#0f172a; background:transparent; }
.field-input::placeholder { color:#cbd5e1; }
.input-check { padding:0 14px; font-size:1rem; flex-shrink:0; }
.field-hint { display:flex; justify-content:space-between; margin-top:8px; font-size:0.78rem; color:#94a3b8; }
.char-count { font-weight:600; }

.info-box { background:#fffbeb; border:1px solid #fde68a; border-radius:12px; padding:14px 16px; font-size:0.85rem; color:#92400e; }

.form-actions { display:flex; gap:12px; }
.btn-secondary-action { flex:0 0 auto; display:inline-flex; align-items:center; padding:13px 20px; border-radius:14px; background:#f1f5f9; color:#475569; font-weight:600; font-size:0.875rem; text-decoration:none; transition:all 0.15s; }
.btn-secondary-action:hover { background:#e2e8f0; color:#334155; }
.btn-primary-action { flex:1; padding:13px 24px; border-radius:14px; color:white; font-weight:700; font-size:0.9rem; border:none; cursor:pointer; transition:all 0.2s ease; }
.btn-edit { background:linear-gradient(135deg, #f59e0b, #d97706); box-shadow:0 4px 14px rgba(245,158,11,0.35); }
.btn-edit:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(245,158,11,0.45); }
.btn-primary-action:disabled { opacity:0.6; cursor:not-allowed; transform:none; }
.btn-inner { display:flex; align-items:center; justify-content:center; }

@keyframes fadeUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
</style>

<script>
function handleInput(el) {
    const len = el.value.trim().length;
    const wrap = document.getElementById('inputWrap');
    const check = document.getElementById('inputCheck');
    document.getElementById('charCount').textContent = len + '/50';

    if (len === 0) {
        wrap.classList.remove('is-valid','has-error');
        check.innerHTML = '';
    } else if (len < 2) {
        wrap.classList.add('has-error'); wrap.classList.remove('is-valid');
        check.innerHTML = '<i class="bi bi-x-circle-fill text-danger"></i>';
    } else {
        wrap.classList.add('is-valid'); wrap.classList.remove('has-error');
        check.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i>';
    }
}

function handleBlur(el) {
    if (el.value.trim().length === 0) {
        document.getElementById('inputWrap').classList.remove('is-valid','has-error');
        document.getElementById('inputCheck').innerHTML = '';
    }
}

document.getElementById('formEdit').addEventListener('submit', function(e) {
    if (document.getElementById('nama_kategori').value.trim().length < 2) {
        e.preventDefault();
        document.getElementById('inputWrap').classList.add('has-error');
        return;
    }
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.querySelector('.btn-inner').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan…';
});
</script>

<?php include 'layout_footer.php'; ?>