<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['level'] != "anggota") {
    header("location:login.php"); exit();
}
include 'layout_header.php';
?>

<div class="d-flex flex-column flex-shrink-0 p-3 bg-primary text-white" style="min-width: 250px; min-height: 100vh;">
    <a href="#" class="text-white text-decoration-none">
        <span class="fs-4 fw-bold">PerpusMobile</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item"><a href="#" class="nav-link text-white active bg-dark"><i class="bi bi-search me-2"></i> Cari Buku</a></li>
        <li><a href="#" class="nav-link text-white"><i class="bi bi-clock-history me-2"></i> Riwayat Pinjam</a></li>
    </ul>
    <hr>
    <a href="logout.php" class="btn btn-outline-light w-100">Logout</a>
</div>

<div class="container-fluid p-4">
    <div class="alert alert-info shadow-sm">
        <h4>Halo, <?php echo $_SESSION['username']; ?>!</h4>
        <p>Ayo cari buku favoritmu hari ini.</p>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold">Buku Terbaru</div>
                <div class="card-body">
                    <p class="text-muted">Belum ada buku yang tersedia untuk ditampilkan.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>