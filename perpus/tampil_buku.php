<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['username']) || $_SESSION['level'] != "admin") {
    header("location:login.php"); exit();
}

$pesan = $_SESSION['pesan'] ?? null;
$pesan_type = $_SESSION['pesan_type'] ?? 'success';
unset($_SESSION['pesan'], $_SESSION['pesan_type']);

$query = mysqli_query($koneksi, "
    SELECT b.*, k.nama_kategori 
    FROM buku b
    LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
    ORDER BY b.id_buku DESC
");

$buku_list = [];
while ($row = mysqli_fetch_assoc($query)) {
    $buku_list[] = $row;
}
$total = count($buku_list);

include 'layout_header.php';
?>

<main class="main-content">

    <!-- Page Header -->
    <div class="page-header d-flex justify-content-between align-items-start mb-5">
        <div>
            <p class="section-label">Manajemen Koleksi</p>
            <h1 class="page-title">Kelola Buku</h1>
            <p class="page-sub"><?php echo $total; ?> judul buku terdaftar</p>
        </div>
        <a href="tambah_buku.php" class="btn-add-primary">
            <i class="bi bi-plus-lg me-2"></i>Tambah Buku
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

    <?php if ($total == 0): ?>
    <div class="empty-state-container">
        <div class="empty-icon"><i class="bi bi-book"></i></div>
        <h5>Belum ada buku</h5>
        <p>Mulai dengan menambahkan buku pertama ke koleksi perpustakaan</p>
        <a href="tambah_buku.php" class="btn-add-primary mt-3">
            <i class="bi bi-plus-lg me-2"></i>Tambah Buku Pertama
        </a>
    </div>
    <?php else: ?>

    <div class="content-card">
        <div class="table-responsive">
            <table class="table custom-table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Kategori</th>
                        <th>Penerbit</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($buku_list as $row): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="book-icon-sm">
                                    <i class="bi bi-book-half"></i>
                                </div>
                                <div>
                                    <div class="fw-700 text-dark"><?php echo htmlspecialchars($row['judul']); ?></div>
                                    <small class="text-muted"><i class="bi bi-person me-1"></i><?php echo htmlspecialchars($row['penulis']); ?></small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge-category"><?php echo htmlspecialchars($row['nama_kategori'] ?? 'Tanpa Kategori'); ?></span>
                        </td>
                        <td class="text-muted small"><?php echo htmlspecialchars($row['penerbit'] ?: '-'); ?></td>
                        <td>
                            <span class="stok-badge <?php echo $row['stok'] <= 0 ? 'stok-empty' : ($row['stok'] <= 3 ? 'stok-low' : 'stok-ok'); ?>">
                                <?php echo $row['stok']; ?> eks
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="edit_buku.php?id=<?php echo $row['id_buku']; ?>" class="action-btn action-edit" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <button onclick="confirmDelete(<?php echo $row['id_buku']; ?>, '<?php echo htmlspecialchars($row['judul'], ENT_QUOTES); ?>')" 
                                    class="action-btn action-delete" title="Hapus">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

</main>

<!-- Delete Modal -->
<div class="modal-overlay" id="deleteModal" style="display:none;">
    <div class="modal-confirm">
        <div class="modal-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
        <h5>Hapus Buku?</h5>
        <p id="deleteMsg">Buku ini akan dihapus permanen.</p>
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
    display: inline-flex; align-items: center;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: white; padding: 12px 22px; border-radius: 14px;
    font-weight: 600; font-size: 0.875rem; text-decoration: none;
    box-shadow: 0 4px 14px rgba(99,102,241,0.35);
    transition: all 0.2s ease; white-space: nowrap;
}
.btn-add-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(99,102,241,0.45); color: white; }

/* ─── Flash ─── */
.flash-msg { display: flex; align-items: center; padding: 14px 18px; border-radius: 14px; font-weight: 500; font-size: 0.9rem; animation: fadeUp 0.4s ease; }
.flash-success { background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; }
.flash-error   { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
.flash-close { margin-left: auto; background: none; border: none; cursor: pointer; color: inherit; opacity: 0.6; padding: 0 4px; }

/* ─── Content Card ─── */
.content-card {
    background: white; border-radius: 20px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 24px rgba(0,0,0,0.06);
    overflow: hidden;
    animation: fadeUp 0.4s ease;
}

/* ─── Table ─── */
.custom-table thead tr { background: #f8fafc; }
.custom-table thead th { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; border: none; padding: 14px 20px; }
.custom-table tbody td { padding: 16px 20px; border-color: #f1f5f9; vertical-align: middle; }
.custom-table tbody tr { transition: background 0.15s; }
.custom-table tbody tr:hover { background: #f8fafc; }
.fw-700 { font-weight: 700; font-size: 0.9rem; }

/* ─── Book Icon ─── */
.book-icon-sm {
    width: 44px; height: 44px; flex-shrink: 0;
    background: linear-gradient(135deg, #eff6ff, #e0e7ff);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    color: #3b82f6; font-size: 1.2rem;
}

/* ─── Badges ─── */
.badge-category { background: #eff6ff; color: #3b82f6; padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; white-space: nowrap; }
.stok-badge { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; white-space: nowrap; }
.stok-ok    { background: #f0fdf4; color: #15803d; }
.stok-low   { background: #fffbeb; color: #b45309; }
.stok-empty { background: #fff1f2; color: #be123c; }

/* ─── Action Buttons ─── */
.action-btn {
    width: 34px; height: 34px; border-radius: 10px;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 0.85rem; text-decoration: none;
    border: none; cursor: pointer;
    transition: all 0.15s; margin-left: 4px;
}
.action-edit   { background: #eff6ff; color: #3b82f6; }
.action-edit:hover   { background: #3b82f6; color: white; }
.action-delete { background: #fff1f2; color: #ef4444; }
.action-delete:hover { background: #ef4444; color: white; }

/* ─── Empty State ─── */
.empty-state-container { text-align: center; padding: 80px 20px; color: #94a3b8; animation: fadeUp 0.4s ease; }
.empty-icon { font-size: 4rem; margin-bottom: 16px; color: #e2e8f0; }
.empty-state-container h5 { color: #475569; font-weight: 700; font-size: 1.1rem; }
.empty-state-container p { font-size: 0.875rem; }

/* ─── Delete Modal ─── */
.modal-overlay { position: fixed; inset: 0; background: rgba(15,23,42,0.5); backdrop-filter: blur(4px); z-index: 9999; display: flex; align-items: center; justify-content: center; animation: fadeIn 0.2s ease; }
.modal-confirm { background: white; border-radius: 24px; padding: 36px 32px; max-width: 380px; width: 90%; text-align: center; box-shadow: 0 20px 60px rgba(0,0,0,0.2); animation: scaleIn 0.2s ease; }
.modal-icon { font-size: 3rem; color: #ef4444; margin-bottom: 12px; }
.modal-confirm h5 { font-weight: 700; color: #0f172a; margin-bottom: 8px; }
.modal-confirm p { color: #64748b; font-size: 0.9rem; }
.modal-actions { display: flex; gap: 12px; margin-top: 24px; }
.btn-cancel { flex: 1; padding: 12px; border-radius: 12px; background: #f1f5f9; color: #475569; font-weight: 600; border: none; cursor: pointer; transition: all 0.15s; }
.btn-cancel:hover { background: #e2e8f0; }
.btn-confirm-delete { flex: 1; padding: 12px; border-radius: 12px; background: #ef4444; color: white; font-weight: 600; text-decoration: none; text-align: center; transition: all 0.15s; }
.btn-confirm-delete:hover { background: #dc2626; color: white; }

/* ─── Animations ─── */
@keyframes fadeUp { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: translateY(0); } }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes scaleIn { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
</style>

<script>
function confirmDelete(id, nama) {
    document.getElementById('deleteMsg').textContent = `Buku "${nama}" akan dihapus secara permanen.`;
    document.getElementById('deleteLink').href = 'proses_buku.php?hapus_id=' + id;
    document.getElementById('deleteModal').style.display = 'flex';
}
function cancelDelete() {
    document.getElementById('deleteModal').style.display = 'none';
}
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) cancelDelete();
});
</script>

<?php include 'layout_footer.php'; ?>