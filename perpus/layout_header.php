<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpusAdmin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
    :root {
        --sidebar-w: 255px;
        --primary:        #4f46e5;
        --primary-glow:   rgba(79,70,229,0.35);
        --sidebar-bg:     #0f172a;
        --sidebar-text:   #94a3b8;
        --sidebar-hover:  rgba(255,255,255,0.06);
        --sidebar-active: rgba(99,102,241,0.18);
        --active-text:    #a5b4fc;
        --body-bg:        #f4f6fb;
        --card-bg:        #ffffff;
        --text-main:      #0f172a;
        --shadow-card:    0 2px 20px rgba(0,0,0,0.06);
    }
    * { box-sizing: border-box; }
    body {
        font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
        background: var(--body-bg);
        display: flex;
        min-height: 100vh;
        color: var(--text-main);
        margin: 0;
    }
    .sidebar {
        width: var(--sidebar-w);
        background: var(--sidebar-bg);
        display: flex;
        flex-direction: column;
        height: 100vh;
        position: sticky;
        top: 0;
        flex-shrink: 0;
        overflow: hidden;
        box-shadow: inset -1px 0 0 rgba(255,255,255,0.05);
        z-index: 999;
    }
    .sidebar::before {
        content: '';
        position: absolute;
        top: -80px; left: -80px;
        width: 260px; height: 260px;
        background: radial-gradient(circle, rgba(79,70,229,0.25) 0%, transparent 65%);
        pointer-events: none;
        z-index: 0;
    }
    .sidebar-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 26px 22px 22px;
        border-bottom: 1px solid rgba(255,255,255,0.06);
        position: relative; z-index: 1;
    }
    .logo-icon {
        width: 42px; height: 42px;
        background: linear-gradient(135deg, #4f46e5, #818cf8);
        border-radius: 13px;
        display: flex; align-items: center; justify-content: center;
        color: white; font-size: 1.15rem;
        box-shadow: 0 4px 16px var(--primary-glow);
        flex-shrink: 0;
    }
    .logo-name    { font-size: 1rem; font-weight: 800; color: white; line-height: 1.2; letter-spacing: -0.3px; }
    .logo-tagline { font-size: 0.65rem; color: var(--sidebar-text); font-weight: 500; text-transform: uppercase; letter-spacing: 0.8px; }
    .sidebar-nav {
        flex: 1;
        padding: 14px 12px;
        overflow-y: auto;
        scrollbar-width: none;
        position: relative; z-index: 1;
    }
    .sidebar-nav::-webkit-scrollbar { display: none; }
    .nav-section {
        font-size: 0.62rem; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1.2px;
        color: rgba(148,163,184,0.45);
        padding: 14px 12px 6px;
    }
    .sidebar-nav .nav-link {
        display: flex; align-items: center; gap: 11px;
        padding: 10px 12px; border-radius: 11px;
        color: var(--sidebar-text); font-size: 0.855rem; font-weight: 500;
        text-decoration: none; margin-bottom: 2px;
        transition: background 0.15s, color 0.15s;
        position: relative;
    }
    .nav-link-icon {
        width: 32px; height: 32px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.9rem; background: rgba(255,255,255,0.05);
        transition: background 0.15s, color 0.15s; flex-shrink: 0;
    }
    .sidebar-nav .nav-link:hover { background: var(--sidebar-hover); color: white; }
    .sidebar-nav .nav-link:hover .nav-link-icon { background: rgba(99,102,241,0.2); color: var(--active-text); }
    .sidebar-nav .nav-link.active { background: var(--sidebar-active) !important; color: var(--active-text) !important; }
    .sidebar-nav .nav-link.active .nav-link-icon { background: rgba(99,102,241,0.3); color: var(--active-text); }
    .sidebar-nav .nav-link.active::after {
        content: ''; position: absolute;
        left: 0; top: 20%; bottom: 20%;
        width: 3px; background: var(--active-text); border-radius: 0 4px 4px 0;
    }
    .sidebar-footer {
        padding: 14px 12px 18px;
        border-top: 1px solid rgba(255,255,255,0.06);
        position: relative; z-index: 1;
    }
    .user-chip {
        display: flex; align-items: center; gap: 10px;
        padding: 10px 12px; border-radius: 11px;
        background: rgba(255,255,255,0.05); margin-bottom: 10px;
    }
    .user-avatar {
        width: 34px; height: 34px; border-radius: 9px;
        background: linear-gradient(135deg, #4f46e5, #818cf8);
        color: white; font-weight: 700; font-size: 0.875rem;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .user-name { font-size: 0.8rem; font-weight: 700; color: white; line-height: 1.2; }
    .user-role { font-size: 0.68rem; color: var(--sidebar-text); }
    .btn-logout {
        display: flex; align-items: center; justify-content: center; gap: 8px;
        width: 100%; padding: 10px; border-radius: 11px;
        background: rgba(239,68,68,0.08); color: #f87171;
        font-size: 0.825rem; font-weight: 600;
        border: 1px solid rgba(239,68,68,0.15); text-decoration: none; transition: all 0.15s;
    }
    .btn-logout:hover { background: rgba(239,68,68,0.18); color: #fca5a5; border-color: rgba(239,68,68,0.3); }
    .main-content {
        flex: 1;
        padding: 36px 40px;
        overflow-y: auto;
        min-width: 0;
    }
    .card-modern {
        background: var(--card-bg); border: none !important;
        border-radius: 18px; box-shadow: var(--shadow-card);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-modern:hover { transform: translateY(-3px); box-shadow: 0 10px 32px rgba(0,0,0,0.09); }
    .card-stat {
        background: var(--card-bg); border: none; border-radius: 16px;
        box-shadow: var(--shadow-card); transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .card-stat:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(0,0,0,0.09); }
    .icon-square {
        width: 48px; height: 48px; border-radius: 13px;
        display: flex; align-items: center; justify-content: center; transition: transform 0.2s;
    }
    @media (max-width: 768px) {
        .sidebar { display: none; }
        .main-content { padding: 20px 18px; }
    }
    </style>
</head>
<body>
<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="bi bi-book-half"></i></div>
        <div>
            <div class="logo-name">PerpusAdmin</div>
            <div class="logo-tagline">Sistem Perpustakaan</div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Menu Utama</div>
        <a href="halaman_admin.php" class="nav-link <?php echo ($current_page=='halaman_admin.php')?'active':''; ?>">
            <span class="nav-link-icon"><i class="bi bi-grid-fill"></i></span>Dashboard
        </a>
        <div class="nav-section">Koleksi</div>
        <a href="tampil_kategori.php" class="nav-link <?php echo in_array($current_page,['tampil_kategori.php','tambah_kategori.php','edit_kategori.php'])?'active':''; ?>">
            <span class="nav-link-icon"><i class="bi bi-tags-fill"></i></span>Kategori Buku
        </a>
        <a href="tampil_buku.php" class="nav-link <?php echo in_array($current_page,['tampil_buku.php','tambah_buku.php','edit_buku.php'])?'active':''; ?>">
            <span class="nav-link-icon"><i class="bi bi-journal-bookmark-fill"></i></span>Kelola Buku
        </a>
        <div class="nav-section">Anggota &amp; Sirkulasi</div>
        <a href="tampil_anggota.php" class="nav-link <?php echo in_array($current_page,['tampil_anggota.php','tambah_anggota.php','edit_anggota.php'])?'active':''; ?>">
            <span class="nav-link-icon"><i class="bi bi-people-fill"></i></span>Data Anggota
        </a>
        <a href="tampil_peminjaman.php" class="nav-link <?php echo in_array($current_page,['tampil_peminjaman.php','tambah_peminjaman.php'])?'active':''; ?>">
            <span class="nav-link-icon"><i class="bi bi-arrow-left-right"></i></span>Peminjaman
        </a>
        <a href="tampil_pengembalian.php" class="nav-link <?php echo ($current_page=='tampil_pengembalian.php')?'active':''; ?>">
            <span class="nav-link-icon"><i class="bi bi-arrow-return-left"></i></span>Pengembalian
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="user-chip">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['username'] ?? 'A', 0, 1)); ?></div>
            <div>
                <div class="user-name"><?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
        <a href="logout.php" class="btn-logout"><i class="bi bi-box-arrow-left"></i> Logout</a>
    </div>
</div>