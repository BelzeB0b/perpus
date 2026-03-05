<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['username']) || $_SESSION['level'] != "admin") {
    header("location:login.php"); exit();
}

// ─── TAMBAH KATEGORI ───────────────────────────────────────────────
if (isset($_POST['aksi_simpan'])) {
    // CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['pesan'] = "Permintaan tidak valid (CSRF).";
        $_SESSION['pesan_type'] = "error";
        header("location:tambah_kategori.php"); exit();
    }

    $nama = trim($_POST['nama_kategori']);

    // Validasi
    if (strlen($nama) < 2 || strlen($nama) > 50) {
        $_SESSION['pesan'] = "Nama kategori harus antara 2–50 karakter.";
        $_SESSION['pesan_type'] = "error";
        header("location:tambah_kategori.php"); exit();
    }

    // Cek duplikat
    $cek = mysqli_prepare($koneksi, "SELECT id_kategori FROM kategori WHERE nama_kategori = ?");
    mysqli_stmt_bind_param($cek, "s", $nama);
    mysqli_stmt_execute($cek);
    mysqli_stmt_store_result($cek);
    if (mysqli_stmt_num_rows($cek) > 0) {
        $_SESSION['pesan'] = "Kategori \"$nama\" sudah ada.";
        $_SESSION['pesan_type'] = "error";
        header("location:tambah_kategori.php"); exit();
    }
    mysqli_stmt_close($cek);

    // Insert
    $stmt = mysqli_prepare($koneksi, "INSERT INTO kategori (nama_kategori) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $nama);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['pesan'] = "Kategori \"$nama\" berhasil ditambahkan!";
        $_SESSION['pesan_type'] = "success";
    } else {
        $_SESSION['pesan'] = "Gagal menyimpan kategori. Silakan coba lagi.";
        $_SESSION['pesan_type'] = "error";
    }
    mysqli_stmt_close($stmt);
    header("location:tampil_kategori.php"); exit();
}

// ─── HAPUS KATEGORI ───────────────────────────────────────────────
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    // Ambil nama dulu untuk pesan
    $ambil = mysqli_prepare($koneksi, "SELECT nama_kategori FROM kategori WHERE id_kategori = ?");
    mysqli_stmt_bind_param($ambil, "i", $id);
    mysqli_stmt_execute($ambil);
    $result = mysqli_stmt_get_result($ambil);
    $row = mysqli_fetch_assoc($result);
    $nama = $row['nama_kategori'] ?? 'Kategori';
    mysqli_stmt_close($ambil);

    $stmt = mysqli_prepare($koneksi, "DELETE FROM kategori WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['pesan'] = "Kategori \"$nama\" berhasil dihapus.";
        $_SESSION['pesan_type'] = "success";
    } else {
        $_SESSION['pesan'] = "Gagal menghapus kategori. Mungkin masih digunakan oleh buku.";
        $_SESSION['pesan_type'] = "error";
    }
    mysqli_stmt_close($stmt);
    header("location:tampil_kategori.php"); exit();
}

// ─── UPDATE KATEGORI ──────────────────────────────────────────────
if (isset($_POST['update'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $_SESSION['pesan'] = "Permintaan tidak valid (CSRF).";
        $_SESSION['pesan_type'] = "error";
        header("location:tampil_kategori.php"); exit();
    }

    $id   = (int) $_POST['id_kategori'];
    $nama = trim($_POST['nama_kategori']);

    if (strlen($nama) < 2 || strlen($nama) > 50) {
        $_SESSION['pesan'] = "Nama kategori harus antara 2–50 karakter.";
        $_SESSION['pesan_type'] = "error";
        header("location:edit_kategori.php?id=$id"); exit();
    }

    $stmt = mysqli_prepare($koneksi, "UPDATE kategori SET nama_kategori = ? WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "si", $nama, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['pesan'] = "Kategori berhasil diperbarui menjadi \"$nama\".";
        $_SESSION['pesan_type'] = "success";
    } else {
        $_SESSION['pesan'] = "Gagal memperbarui kategori.";
        $_SESSION['pesan_type'] = "error";
    }
    mysqli_stmt_close($stmt);
    header("location:tampil_kategori.php"); exit();
}

// Default redirect
header("location:tampil_kategori.php"); exit();
?>