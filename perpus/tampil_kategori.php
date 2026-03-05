<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['level'] != "admin") {
    header("location:login.php"); exit();
}

// Pesan flash dari session
$pesan = $_SESSION['pesan'] ?? null;
$pesan_type = $_SESSION['pesan_type'] ?? 'success';
unset($_SESSION['pesan'], $_SESSION['pesan_type']);

// Hitung jumlah buku per kategori
$query = mysqli_query($koneksi, "
    SELECT k.*, COUNT(b.id_buku) as jumlah_buku
    FROM kategori k
    LEFT JOIN buku b ON b.id_kategori = k.id_kategori
    GROUP BY k.id_kategori
    ORDER BY k.nama_kategori ASC
");

include 'layout_header.php';
?>

<main class="main-content">

    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-start mb-5">
        <div>
            <p class="section-label">Manajemen</p>
            <h1 class="page-title">Kategori Buku</h1>
            <p class="page-sub">Kelola semua kategori buku di perpustakaan</p>
        </div>
        <a href="tambah_kategori.php" class="btn-add-primary">
            <i class="bi bi-plus-lg me-2"></i>Tambah Kategori
        </a>
    </div>

    <!-- Flash Message -->
    <?php if ($pesan): ?>
    <div class="flash-msg flash-<?php echo $pesan_type; ?> mb-4" id="flashMsg">
        <i class="bi bi-<?php echo $pesan_type === 'success' ? 'check-circle-fill' : 'x-circle-fill'; ?> me-2"></i>
        <?php echo htmlspecialchars($pesan); ?>
        <button onclick="document.getElementById('flashMsg').remove()" class="flash-close"><i class="bi bi-x"></i></button>
    </div>
    <?php endif; ?>

    <!-- Category Grid -->
    <?php $total = mysqli_num_rows($query); ?>

    <?php if ($total == 0): ?>
    <div class="empty-state-container">
        <div class="empty-icon"><i class="bi bi-tags"></i></div>
        <h5>Belum ada kategori</h5>
        <p>Mulai dengan menambahkan kategori buku pertama Anda</p>
        <a href="tambah_kategori.php" class="btn-add-primary mt-3">
            <i class="bi bi-plus-lg me-2"></i>Tambah Kategori Pertama
        </a>
    </div>
    <?php else: ?>

    <!-- Summary bar -->
    <div class="summary-bar mb-4">
        <span><i class="bi bi-grid-3x3-gap-fill me-2 text-primary"></i><strong><?php echo $total; ?></strong> kategori ditemukan</span>
    </div>

    <div class="row g-4">
        <?php
        $colors = ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#ec4899','#14b8a6'];
        $i = 0;
        mysqli_data_seek($query, 0);
        while ($data = mysqli_fetch_assoc($query)):
            $color = $colors[$i % count($colors)];
            $i++;
        ?>
        <div class="col-sm-6 col-lg-4">
            <div class="category-card" style="--accent: <?php echo $color; ?>">
                <div class="category-top">
                    <div class="category-icon">
                        <i class="bi bi-tag-fill"></i>
                    </div>
                    <div class="category-actions">
                        <a href="edit_kategori.php?id=<?php echo $data['id_kategori']; ?>" 
                           class="action-btn action-edit" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="proses_kategori.php?hapus=<?php echo $data['id_kategori']; ?>" 
                           class="action-btn action-delete" 
                           title="Hapus"
                           onclick="return confirmDelete('<?php echo htmlspecialchars($data['nama_kategori']); ?>')">
                            <i class="bi bi-trash3"></i>
                        </a>
                    </div>
                </div>
                <div class="category-body">
                    <h5 class="category-name"><?php echo htmlspecialchars($data['nama_kategori']); ?></h5>
                    <div class="category-meta">
                        <span class="book-count">
                            <i class="bi bi-book me-1"></i>
                            <?php echo $data['jumlah_buku']; ?> Buku
                        </span>
                        <span class="category-id">ID #<?php echo $data['id_kategori']; ?></span>
                    </div>
                </div>
                <div class="category-bar"></div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>

</main>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal" style="display:none;">
    <div class="modal-confirm">
        <div class="modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <h5>Hapus Kategori?</h5>
        <p id="deleteMsg">Kategori ini akan dihapus permanen.</p>
        <div class="modal-actions">
            <button onclick="cancelDelete()" class="btn-cancel">Batal</button>
            <a href="#" id="deleteLink" class="btn-confirm-delete">Ya, Hapus</a>
        </div>
    </div>
</div>

<style>
/* ─── Page Header ─── */
.section-label { text-transform: uppercase; font-size: 0.75rem; font-weight: 600; color: #3b82f6; letter-spacing: 1px; margin-bottom: 4px; }
.page-title { font-size: 1.9rem; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
.page-sub { color: #94a3b8; font-size: 0.875rem; margin: 0; }

.btn-add-primary {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: white;
    padding: 12px 22px;
    border-radius: 14px;
    font-weight: 600;
    font-size: 0.875rem;
    text-decoration: none;
    box-shadow: 0 4px 14px rgba(99,102,241,0.35);
    transition: all 0.2s ease;
    white-space: nowrap;
}
.btn-add-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(99,102,241,0.45); color: white; }

/* ─── Flash Message ─── */
.flash-msg {
    display: flex;
    align-items: center;
    padding: 14px 18px;
    border-radius: 14px;
    font-weight: 500;
    font-size: 0.9rem;
    animation: fadeUp 0.4s ease;
}
.flash-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.flash-error   { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
.flash-close { margin-left: auto; background: none; border: none; cursor: pointer; color: inherit; opacity: 0.6; padding: 0 4px; }

/* ─── Summary Bar ─── */
.summary-bar { font-size: 0.875rem; color: #64748b; }

/* ─── Category Card ─── */
.category-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 2px 12px rgba(0,0,0,0.05);
    overflow: hidden;
    position: relative;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    animation: fadeUp 0.4s ease both;
}
.category-card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.1); }

.category-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 20px 20px 0;
}
.category-icon {
    width: 48px; height: 48px;
    border-radius: 14px;
    background: color-mix(in srgb, var(--accent) 15%, white);
    color: var(--accent);
    font-size: 1.3rem;
    display: flex; align-items: center; justify-content: center;
}
.category-actions { display: flex; gap: 8px; }
.action-btn {
    width: 34px; height: 34px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.85rem;
    text-decoration: none;
    transition: all 0.15s;
}
.action-edit  { background: #eff6ff; color: #3b82f6; }
.action-edit:hover  { background: #3b82f6; color: white; }
.action-delete { background: #fff1f2; color: #ef4444; }
.action-delete:hover { background: #ef4444; color: white; }

.category-body { padding: 16px 20px 18px; }
.category-name { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin-bottom: 10px; }
.category-meta { display: flex; justify-content: space-between; align-items: center; }
.book-count { font-size: 0.8rem; font-weight: 600; color: var(--accent); background: color-mix(in srgb, var(--accent) 10%, white); padding: 4px 10px; border-radius: 20px; }
.category-id { font-size: 0.75rem; color: #cbd5e1; }

.category-bar { height: 4px; background: var(--accent); opacity: 0.7; }

/* ─── Empty State ─── */
.empty-state-container {
    text-align: center;
    padding: 80px 20px;
    color: #94a3b8;
    animation: fadeUp 0.4s ease;
}
.empty-icon {
    font-size: 4rem;
    margin-bottom: 16px;
    color: #e2e8f0;
}
.empty-state-container h5 { color: #475569; font-weight: 700; font-size: 1.1rem; }
.empty-state-container p { font-size: 0.875rem; }

/* ─── Delete Modal ─── */
.modal-overlay {
    position: fixed; inset: 0;
    background: rgba(15,23,42,0.5);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: flex; align-items: center; justify-content: center;
    animation: fadeIn 0.2s ease;
}
.modal-confirm {
    background: white;
    border-radius: 24px;
    padding: 36px 32px;
    max-width: 380px;
    width: 90%;
    text-align: center;
    box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    animation: scaleIn 0.2s ease;
}
.modal-icon { font-size: 3rem; color: #ef4444; margin-bottom: 12px; }
.modal-confirm h5 { font-weight: 700; color: #0f172a; margin-bottom: 8px; }
.modal-confirm p { color: #64748b; font-size: 0.9rem; }
.modal-actions { display: flex; gap: 12px; margin-top: 24px; }
.btn-cancel {
    flex: 1; padding: 12px; border-radius: 12px;
    background: #f1f5f9; color: #475569; font-weight: 600;
    border: none; cursor: pointer; transition: all 0.15s;
}
.btn-cancel:hover { background: #e2e8f0; }
.btn-confirm-delete {
    flex: 1; padding: 12px; border-radius: 12px;
    background: #ef4444; color: white; font-weight: 600;
    text-decoration: none; text-align: center;
    transition: all 0.15s;
}
.btn-confirm-delete:hover { background: #dc2626; color: white; }

/* ─── Animations ─── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(16px); }
    to   { opacity: 1; transform: translateY(0); }
}
@keyframes fadeIn  { from { opacity: 0; } to { opacity: 1; } }
@keyframes scaleIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
</style>

<script>
let pendingDeleteUrl = '';

function confirmDelete(nama) {
    document.getElementById('deleteMsg').textContent = `Kategori "${nama}" akan dihapus secara permanen dan tidak dapat dikembalikan.`;
    document.getElementById('deleteLink').href = event.currentTarget.href;
    document.getElementById('deleteModal').style.display = 'flex';
    return false;
}

function cancelDelete() {
    document.getElementById('deleteModal').style.display = 'none';
}

// Tutup modal jika klik di luar
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) cancelDelete();
});
</script>

<?php include 'layout_footer.php'; ?>