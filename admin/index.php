<?php
session_start();
include '../koneksi.php';

// Cek login (sesuaikan dengan session yang Anda gunakan)
if (!isset($_SESSION['id'])) {
    header('Location: ../login.php');
    exit;
}

// 1. Ambil Data Statistik
$q_buku = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM books");
$total_buku = mysqli_fetch_assoc($q_buku)['total'];

$q_user = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM users");
$total_user = mysqli_fetch_assoc($q_user)['total'];

$q_stok = mysqli_query($koneksi, "SELECT SUM(stok) as total FROM books");
$total_stok = mysqli_fetch_assoc($q_stok)['total'] ?? 0;

// 2. Ambil 5 Buku Terbaru
$q_recent = mysqli_query($koneksi, "SELECT * FROM books ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <style>
    /* =========================================
           CSS MANDIRI UNTUK DASHBOARD ADMIN
           ========================================= */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
        background-color: #f1f5f9;
        color: #1e293b;
        line-height: 1.5;
    }

    a {
        text-decoration: none;
    }

    .container {
        max-width: 1100px;
        margin: 30px auto;
        padding: 0 20px;
    }

    /* Header Dashboard */
    .header-dashboard {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        padding: 15px 25px;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 15px;
    }

    .brand-section {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .logo-unpam {
        height: 55px;
        width: auto;
        object-fit: contain;
    }

    .brand-text h2 {
        font-size: 16px;
        margin: 0;
        color: #0f172a;
        text-transform: uppercase;
    }

    .brand-text p {
        margin: 2px 0 0 0;
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }

    .user-section {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .greeting {
        font-size: 14px;
        color: #334155;
    }

    /* Tombol-tombol */
    .btn {
        display: inline-block;
        padding: 9px 16px;
        border-radius: 6px;
        border: none;
        font-size: 14px;
        font-weight: bold;
        cursor: pointer;
        text-align: center;
        transition: all 0.2s;
    }

    .btn:hover {
        opacity: 0.85;
    }

    .btn-success {
        background: #10b981;
        color: white;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-gray {
        background: #6b7280;
        color: white;
    }

    .btn-danger {
        background: #ef4444;
        color: white;
    }

    .btn-outline {
        background: white;
        color: #2563eb;
        border: 1px solid #2563eb;
    }

    .btn-outline:hover {
        background: #eff6ff;
    }

    /* Action Bar (Tombol Menu) */
    .action-buttons {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 25px;
    }

    /* Grid Statistik */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
        border-left: 5px solid #2563eb;
    }

    .stat-card.green {
        border-left-color: #10b981;
    }

    .stat-card.orange {
        border-left-color: #f59e0b;
    }

    .stat-card h4 {
        margin: 0;
        color: #64748b;
        font-size: 12px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-card .value {
        font-size: 32px;
        font-weight: bold;
        color: #0f172a;
        margin-top: 5px;
    }

    /* Card & Tabel */
    .card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
    }

    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
    }

    .card-header h3 {
        margin: 0;
        font-size: 18px;
        color: #0f172a;
    }

    .card-header a {
        color: #2563eb;
        font-size: 14px;
        font-weight: bold;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    th,
    td {
        padding: 12px 10px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    th {
        background: #f8fafc;
        color: #475569;
        font-weight: bold;
        font-size: 13px;
    }

    tr:hover {
        background: #f8fafc;
    }

    /* Badge Stok */
    .badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    /* Cover Gambar Tabel */
    .img-cover {
        width: 40px;
        height: 55px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid #e2e8f0;
    }

    .no-cover {
        width: 40px;
        height: 55px;
        background: #e2e8f0;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: #94a3b8;
    }
    </style>
</head>

<body>

    <div class="container">

        <!-- HEADER DASHBOARD -->
        <div class="header-dashboard">
            <div class="brand-section">
                <img src="../assets/img/logo-unpam.png" alt="Logo UNPAM" class="logo-unpam">
                <div class="brand-text">
                    <h2>Universitas Pamulang</h2>
                    <p>Program Studi Sistem Informasi</p>
                </div>
            </div>
            <div class="user-section">
                <div class="greeting">
                    Halo, <b><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?></b> </div>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <!-- TOMBOL AKSI -->
        <div class="action-buttons">
            <a href="buku.php" class="btn btn-success">Kelola Buku</a>
            <a href="user.php" class="btn btn-primary">Kelola User</a>
            <a href="laporan_pdf.php" target="_blank" class="btn btn-gray">Cetak PDF</a>
        </div>

        <!-- KOTAK STATISTIK -->
        <div class="stats-grid">
            <div class="stat-card">
                <h4>Total Judul Buku</h4>
                <div class="value"><?= $total_buku ?></div>
            </div>
            <div class="stat-card green">
                <h4>Total Stok Buku</h4>
                <div class="value"><?= $total_stok ?></div>
            </div>
            <div class="stat-card orange">
                <h4>Total Akun User</h4>
                <div class="value"><?= $total_user ?></div>
            </div>
        </div>

        <!-- TABEL BUKU TERBARU -->
        <div class="card">
            <div class="card-header">
                <h3>📚 Buku Terbaru</h3>
                <a href="buku.php">Lihat Semua →</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th style="width:60px;">Cover</th>
                        <th>Judul & Penulis</th>
                        <th>Kategori</th>
                        <th>Tahun</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($q_recent) == 0): ?>
                    <tr>
                        <td colspan="5" style="text-align:center; color:#999; padding:20px;">Belum ada buku yang
                            ditambahkan.</td>
                    </tr>
                    <?php endif; ?>

                    <?php while ($b = mysqli_fetch_assoc($q_recent)): ?>
                    <tr>
                        <td>
                            <?php if ($b['cover']): ?>
                            <img src="../uploads/<?= $b['cover'] ?>" class="img-cover">
                            <?php else: ?>
                            <div class="no-cover">N/A</div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <strong><?= htmlspecialchars($b['judul']) ?></strong><br>
                            <small style="color:#64748b;"><?= htmlspecialchars($b['penulis']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($b['kategori'] ?: '-') ?></td>
                        <td><?= htmlspecialchars($b['tahun_terbit'] ?: '-') ?></td>
                        <td>
                            <span class="badge <?= $b['stok'] > 0 ? 'badge-success' : 'badge-danger' ?>">
                                <?= $b['stok'] ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>

</body>

</html>