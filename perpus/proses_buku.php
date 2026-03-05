<?php
session_start();
include 'koneksi.php';

// Cek login admin
if (!isset($_SESSION['username']) || $_SESSION['level'] != "admin") {
    header("location:login.php"); exit();
}

// ─── TAMBAH BUKU ──────────────────────────────────────────────────
if (isset($_POST['aksi_tambah'])) {
    // 1. Validasi CSRF Token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['pesan'] = "Permintaan tidak valid (CSRF).";
        $_SESSION['pesan_type'] = "error";
        header("location:tambah_buku.php"); exit();
    }

    // 2. Ambil & Bersihkan Data Input
    $judul       = trim($_POST['judul']);
    $penulis     = trim($_POST['penulis']);
    $penerbit    = trim($_POST['penerbit']);
    $id_kategori = (int) $_POST['id_kategori'];
    $stok        = (int) $_POST['stok'];

    // 3. Validasi Sederhana
    if (empty($judul) || empty($penulis) || empty($id_kategori)) {
        $_SESSION['pesan'] = "Judul, Penulis, dan Kategori wajib diisi!";
        $_SESSION['pesan_type'] = "error";
        header("location:tambah_buku.php"); exit();
    }

    // 4. Query Insert dengan Prepared Statement
    $sql  = "INSERT INTO buku (judul, penulis, penerbit, id_kategori, stok) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($koneksi, $sql);
    
    // "sssii" berarti: string, string, string, integer, integer
    mysqli_stmt_bind_param($stmt, "sssii", $judul, $penulis, $penerbit, $id_kategori, $stok);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['pesan'] = "Buku baru berhasil ditambahkan!";
        $_SESSION['pesan_type'] = "success";
        header("location:tampil_buku.php");
    } else {
        $_SESSION['pesan'] = "Gagal menambah buku: " . mysqli_error($koneksi);
        $_SESSION['pesan_type'] = "error";
        header("location:tambah_buku.php");
    }

    mysqli_stmt_close($stmt);
    exit();
}

// ─── HAPUS BUKU (Opsional - Jika ingin langsung dipasang) ──────────
if (isset($_GET['hapus_id'])) {
    $id = (int) $_GET['hapus_id'];
    
    $sql  = "DELETE FROM buku WHERE id_buku = ?";
    $stmt = mysqli_prepare($koneksi, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['pesan'] = "Buku berhasil dihapus.";
        $_SESSION['pesan_type'] = "success";
    } else {
        $_SESSION['pesan'] = "Gagal menghapus buku.";
        $_SESSION['pesan_type'] = "error";
    }
    
    mysqli_stmt_close($stmt);
    header("location:tampil_buku.php");
    exit();
}

// Jika nyasar ke file ini tanpa aksi, kembalikan ke daftar buku
header("location:tampil_buku.php");
exit();