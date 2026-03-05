<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != "admin") {
    header("location:login.php"); exit();
}
include 'koneksi.php';

// Ambil statistik dari database (gunakan prepared statements)
$total_buku = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM buku"))['total'] ?? 0;
$total_anggota = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM anggota"))['total'] ?? 0;
$sedang_dipinjam = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam'"))['total'] ?? 0;
$terlambat = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM peminjaman WHERE status='dipinjam' AND tgl_kembali < CURDATE()"))['total'] ?? 0;

// Aktivitas terbaru (5 peminjaman terakhir)
$aktivitas = mysqli_query($koneksi, "
    SELECT p.*, a.nama_lengkap, b.judul 
    FROM peminjaman p
    JOIN anggota a ON p.id_anggota = a.id_anggota
    JOIN buku b ON p.id_buku = b.id_buku
    ORDER BY p.tgl_pinjam DESC LIMIT 5
");

include 'layout_header.php';
?>

<main class="main-content">

    <!-- Page Header -->
    <div class="page-header mb-5">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <p class="greeting-label">Selamat datang kembali 👋</p>
                <h1 class="page-title"><?php echo htmlspecialchars($_SESSION['username']); ?></h1>
                <p class="page-sub"><?php echo date('l, d F Y'); ?></p>
            </div>
            <div class="date-badge">
                <i class="bi bi-calendar3 me-2"></i>
                Dashboard Admin
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-4 mb-5">
        <div class="col-6 col-md-3">
            <div class="stat-card stat-blue">
                <div class="stat-icon"><i class="bi bi-book-half"></i></div>
                <div class="stat-number"><?php echo number_format($total_buku); ?></div>
                <div class="stat-label">Total Buku</div>
                <div class="stat-bar"></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-green">
                <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                <div class="stat-number"><?php echo number_format($total_anggota); ?></div>
                <div class="stat-label">Anggota</div>
                <div class="stat-bar"></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-amber">
                <div class="stat-icon"><i class="bi bi-arrow-left-right"></i></div>
                <div class="stat-number"><?php echo number_format($sedang_dipinjam); ?></div>
                <div class="stat-label">Dipinjam</div>
                <div class="stat-bar"></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-red">
                <div class="stat-icon"><i class="bi bi-exclamation-triangle-fill"></i></div>
                <div class="stat-number"><?php echo number_format($terlambat); ?></div>
                <div class="stat-label">Terlambat</div>
                <div class="stat-bar"></div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="content-card">
        <div class="content-card-header">
            <div>
                <h5 class="content-card-title">Aktivitas Terbaru</h5>
                <p class="content-card-sub">5 peminjaman terakhir</p>
            </div>
            <a href="tampil_peminjaman.php" class="btn-link-custom">Lihat semua <i class="bi bi-arrow-right ms-1"></i></a>
        </div>

        <?php if (mysqli_num_rows($aktivitas) > 0): ?>
        <div class="activity-list">
            <?php while ($row = mysqli_fetch_assoc($aktivitas)):
                $terlambat_row = (strtotime($row['tgl_kembali']) < time() && $row['status'] == 'dipinjam');
            ?>
            <div class="activity-item">
                <div class="activity-avatar">
                    <?php echo strtoupper(substr($row['nama_lengkap'], 0, 1)); ?>
                </div>
                <div class="activity-info flex-grow-1">
                    <div class="activity-name"><?php echo htmlspecialchars($row['nama_lengkap']); ?></div>
                    <div class="activity-book"><i class="bi bi-book me-1"></i><?php echo htmlspecialchars($row['judul']); ?></div>
                </div>
                <div class="text-end">
                    <div class="activity-date"><?php echo date('d M Y', strtotime($row['tgl_pinjam'])); ?></div>
                    <?php if ($terlambat_row): ?>
                        <span class="badge-status badge-late">Terlambat</span>
                    <?php elseif ($row['status'] == 'dipinjam'): ?>
                        <span class="badge-status badge-borrowed">Dipinjam</span>
                    <?php else: ?>
                        <span class="badge-status badge-returned">Dikembalikan</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>Belum ada aktivitas peminjaman</p>
        </div>
        <?php endif; ?>
    </div>

</main>

<style>
/* ─── Page Header ─── */
.page-header { animation: fadeUp 0.5s ease; }
.greeting-label { color: #64748b; font-size: 0.85rem; font-weight: 500; margin-bottom: 4px; letter-spacing: 0.5px; text-transform: uppercase; }
.page-title { font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 4px; }
.page-sub { color: #94a3b8; font-size: 0.875rem; }
.date-badge {
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    color: #475569;
    padding: 10px 18px;
    border-radius: 50px;
    font-size: 0.85rem;
    font-weight: 600;
}

/* ─── Stat Cards ─── */
.stat-card {
    border-radius: 20px;
    padding: 24px 20px 16px;
    position: relative;
    overflow: hidden;
    color: white;
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.3s ease;
    animation: fadeUp 0.5s ease both;
}
.stat-card:hover { transform: translateY(-10px) scale(1.03); box-shadow: 0 24px 50px rgba(0,0,0,0.3); cursor: pointer; }

.stat-blue  { background: linear-gradient(135deg, #3b82f6, #1d4ed8); }
.stat-green { background: linear-gradient(135deg, #10b981, #047857); animation-delay: 0.1s; }
.stat-amber { background: linear-gradient(135deg, #f59e0b, #b45309); animation-delay: 0.2s; }
.stat-red   { background: linear-gradient(135deg, #ef4444, #b91c1c); animation-delay: 0.3s; }

.stat-icon { font-size: 1.8rem; opacity: 0.85; margin-bottom: 12px; }
.stat-number { font-size: 2.2rem; font-weight: 800; line-height: 1; }
.stat-label { font-size: 0.8rem; font-weight: 500; opacity: 0.85; margin-top: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
.stat-bar {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 4px;
    background: rgba(255,255,255,0.3);
    border-radius: 0 0 20px 20px;
}

/* ─── Content Card ─── */
.content-card {
    background: white;
    border-radius: 20px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 24px rgba(0,0,0,0.06);
    padding: 28px;
    animation: fadeUp 0.5s ease 0.4s both;
}
.content-card-header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; }
.content-card-title { font-size: 1.05rem; font-weight: 700; color: #0f172a; margin: 0; }
.content-card-sub { font-size: 0.8rem; color: #94a3b8; margin: 0; }
.btn-link-custom { color: #3b82f6; font-size: 0.85rem; font-weight: 600; text-decoration: none; }
.btn-link-custom:hover { color: #1d4ed8; }

/* ─── Activity ─── */
.activity-list { display: flex; flex-direction: column; gap: 4px; }
.activity-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 16px;
    border-radius: 12px;
    transition: background 0.15s;
}
.activity-item:hover { background: #f8fafc; }
.activity-avatar {
    width: 42px; height: 42px;
    border-radius: 12px;
    background: linear-gradient(135deg, #3b82f6, #6366f1);
    color: white;
    font-weight: 700;
    font-size: 1rem;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.activity-name { font-weight: 600; font-size: 0.9rem; color: #0f172a; }
.activity-book { font-size: 0.78rem; color: #94a3b8; margin-top: 2px; }
.activity-date { font-size: 0.78rem; color: #94a3b8; margin-bottom: 4px; }

.badge-status { font-size: 0.7rem; font-weight: 600; padding: 3px 10px; border-radius: 20px; }
.badge-borrowed { background: #eff6ff; color: #3b82f6; }
.badge-returned { background: #f0fdf4; color: #10b981; }
.badge-late     { background: #fff1f2; color: #ef4444; }

/* ─── Empty State ─── */
.empty-state { text-align: center; padding: 60px 20px; color: #cbd5e1; }
.empty-state i { font-size: 3.5rem; display: block; margin-bottom: 12px; }
.empty-state p { font-size: 0.9rem; margin: 0; }

/* ─── Animation ─── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
}
</style>

<?php include 'layout_footer.php'; ?>