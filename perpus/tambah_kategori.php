<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != "admin") {
    header("location:login.php"); exit();
}
// Generate CSRF token sekali, simpan di session
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    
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
                <div class="form-icon">
                    <i class="bi bi-tags-fill"></i>
                </div>
                <h2 class="form-title">Tambah Kategori</h2>
                <p class="form-subtitle">Buat kategori baru untuk mengelompokkan koleksi buku perpustakaan</p>
            </div>

            <!-- Form Card -->
            <div class="form-card">
                <form action="proses_kategori.php" method="POST" id="formKategori" novalidate>

                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="aksi_simpan" value="1">

                    <div class="field-group mb-4">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                    <div class="field-group mb-4">
                        <label class="field-label" for="nama_kategori">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <div class="input-wrap" id="inputWrap">
                            <span class="input-prefix">
                                <i class="bi bi-tag"></i>
                            </span>
                            <input 
                                type="text" 
                                name="nama_kategori" 
                                id="nama_kategori"
                                class="field-input" 
                                placeholder="Contoh: Novel, Sains, Sejarah…"
                                required
                                minlength="2"
                                maxlength="50"
                                autofocus
                                oninput="handleInput(this)"
                                onblur="handleBlur(this)"
                            >
                            <span class="input-check" id="inputCheck"></span>
                        </div>
                        <div class="field-hint" id="fieldHint">
                            <span id="hintText">Minimal 2 karakter, maksimal 50 karakter</span>
                            <span class="char-count" id="charCount">0/50</span>
                        </div>
                    </div>

                    <!-- Suggestions -->
                    <div class="suggestions-wrap mb-5">
                        <p class="suggestions-label">Saran populer:</p>
                        <div class="suggestions-list">
                            <?php 
                            $suggestions = ['Novel','Biografi','Sains','Sejarah','Teknologi','Fiksi','Filsafat','Psikologi'];
                            foreach ($suggestions as $s): ?>
                            <button type="button" class="suggestion-chip" onclick="setSuggestion('<?php echo $s; ?>')">
                                <?php echo $s; ?>
                            </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <a href="tampil_kategori.php" class="btn-secondary-action">
                            <i class="bi bi-x-lg me-2"></i>Batal
                        </a>
                        <button type="submit" name="simpan" class="btn-primary-action" id="submitBtn">
                            <span class="btn-inner">
                                <i class="bi bi-check-lg me-2"></i>Simpan Kategori
                            </span>
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</main>

<style>
/* ─── Back Link ─── */
.back-link {
    text-decoration: none;
    color: #64748b;
    font-size: 0.875rem;
    font-weight: 500;
    gap: 10px;
    transition: color 0.15s;
}
.back-link:hover { color: #3b82f6; }
.back-arrow {
    width: 32px; height: 32px;
    border-radius: 10px;
    background: #f1f5f9;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem;
    transition: background 0.15s;
}
.back-link:hover .back-arrow { background: #dbeafe; color: #3b82f6; }

/* ─── Form Header ─── */
.form-page-header { text-align: center; }
.form-icon {
    width: 72px; height: 72px;
    border-radius: 22px;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: white;
    font-size: 1.8rem;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 20px;
    box-shadow: 0 8px 24px rgba(99,102,241,0.35);
}
.form-title { font-size: 1.6rem; font-weight: 800; color: #0f172a; margin-bottom: 8px; }
.form-subtitle { color: #94a3b8; font-size: 0.875rem; line-height: 1.6; }

/* ─── Form Card ─── */
.form-card {
    background: white;
    border-radius: 24px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 32px rgba(0,0,0,0.07);
    padding: 36px 32px;
    animation: fadeUp 0.4s ease;
}

/* ─── Field ─── */
.field-label { display: block; font-weight: 700; font-size: 0.875rem; color: #334155; margin-bottom: 10px; }
.input-wrap {
    display: flex;
    align-items: center;
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    transition: border-color 0.2s, box-shadow 0.2s;
    background: white;
}
.input-wrap:focus-within {
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59,130,246,0.12);
}
.input-wrap.has-error { border-color: #ef4444; box-shadow: 0 0 0 4px rgba(239,68,68,0.1); }
.input-wrap.is-valid  { border-color: #10b981; box-shadow: 0 0 0 4px rgba(16,185,129,0.1); }

.input-prefix {
    padding: 0 14px;
    color: #94a3b8;
    font-size: 1rem;
    flex-shrink: 0;
}
.input-wrap:focus-within .input-prefix { color: #3b82f6; }

.field-input {
    flex: 1;
    border: none;
    outline: none;
    padding: 14px 8px;
    font-size: 0.95rem;
    color: #0f172a;
    background: transparent;
}
.field-input::placeholder { color: #cbd5e1; }

.input-check {
    padding: 0 14px;
    font-size: 1rem;
    flex-shrink: 0;
    transition: opacity 0.2s;
}

/* ─── Field Hint ─── */
.field-hint {
    display: flex;
    justify-content: space-between;
    margin-top: 8px;
    font-size: 0.78rem;
    color: #94a3b8;
}
.char-count { font-weight: 600; }

/* ─── Suggestions ─── */
.suggestions-label { font-size: 0.78rem; font-weight: 600; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 10px; }
.suggestions-list { display: flex; flex-wrap: wrap; gap: 8px; }
.suggestion-chip {
    padding: 6px 14px;
    border-radius: 20px;
    border: 1.5px solid #e2e8f0;
    background: #f8fafc;
    color: #475569;
    font-size: 0.8rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.15s;
}
.suggestion-chip:hover {
    border-color: #3b82f6;
    background: #eff6ff;
    color: #3b82f6;
    transform: translateY(-1px);
}

/* ─── Actions ─── */
.form-actions { display: flex; gap: 12px; }
.btn-secondary-action {
    flex: 0 0 auto;
    display: inline-flex;
    align-items: center;
    padding: 13px 20px;
    border-radius: 14px;
    background: #f1f5f9;
    color: #475569;
    font-weight: 600;
    font-size: 0.875rem;
    text-decoration: none;
    transition: all 0.15s;
}
.btn-secondary-action:hover { background: #e2e8f0; color: #334155; }

.btn-primary-action {
    flex: 1;
    padding: 13px 24px;
    border-radius: 14px;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    border: none;
    cursor: pointer;
    box-shadow: 0 4px 14px rgba(99,102,241,0.35);
    transition: all 0.2s ease;
    position: relative;
    overflow: hidden;
}
.btn-primary-action:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(99,102,241,0.45); }
.btn-primary-action:active { transform: scale(0.98); }
.btn-primary-action:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
.btn-inner { display: flex; align-items: center; justify-content: center; }

/* ─── Animation ─── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

<script>
function setSuggestion(val) {
    const input = document.getElementById('nama_kategori');
    input.value = val;
    input.focus();
    handleInput(input);
}

function handleInput(el) {
    const len = el.value.trim().length;
    const wrap = document.getElementById('inputWrap');
    const check = document.getElementById('inputCheck');
    const counter = document.getElementById('charCount');

    counter.textContent = len + '/50';

    if (len === 0) {
        wrap.classList.remove('is-valid','has-error');
        check.innerHTML = '';
    } else if (len < 2) {
        wrap.classList.add('has-error');
        wrap.classList.remove('is-valid');
        check.innerHTML = '<i class="bi bi-x-circle-fill text-danger"></i>';
    } else {
        wrap.classList.add('is-valid');
        wrap.classList.remove('has-error');
        check.innerHTML = '<i class="bi bi-check-circle-fill text-success"></i>';
    }
}

function handleBlur(el) {
    if (el.value.trim().length === 0) {
        document.getElementById('inputWrap').classList.remove('is-valid','has-error');
        document.getElementById('inputCheck').innerHTML = '';
    }
}

document.getElementById('formKategori').addEventListener('submit', function(e) {
    const val = document.getElementById('nama_kategori').value.trim();
    if (val.length < 2) {
        e.preventDefault();
        document.getElementById('inputWrap').classList.add('has-error');
        document.getElementById('nama_kategori').focus();
        return;
    }
    const btn = document.getElementById('submitBtn');
    btn.disabled = true;
    btn.querySelector('.btn-inner').innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan…';
});
</script>

<?php include 'layout_footer.php'; ?>