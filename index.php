<?php
session_start();
include 'koneksi.php';

$cari = trim($_GET['cari'] ?? '');

if ($cari != '') {
    $keyword = '%' . $cari . '%';
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM books WHERE judul LIKE ? OR penulis LIKE ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $keyword, $keyword);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($koneksi, "SELECT * FROM books ORDER BY id DESC");
}

$buku = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Koleksi Buku - Perpustakaan UNPAM</title>
    <style>
    /* CSS DARURAT: Memastikan halaman ini rapi secara mandiri */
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
        margin: 0 auto;
        padding: 20px;
    }

    /* Header & Logo */
    .header-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: white;
        padding: 15px 25px;
        border-radius: 10px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
        margin-bottom: 30px;
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .brand img {
        height: 55px;
        width: auto;
    }

    .brand-text h2 {
        margin: 0;
        font-size: 18px;
        color: #0f172a;
        text-transform: uppercase;
    }

    .brand-text p {
        margin: 0;
        font-size: 13px;
        color: #64748b;
        font-weight: 500;
    }

    /* Tombol Login */
    .btn-login {
        background-color: #2563eb;
        color: white;
        padding: 10px 20px;
        border-radius: 6px;
        font-weight: bold;
        font-size: 14px;
        transition: background 0.2s;
    }

    .btn-login:hover {
        background-color: #1d4ed8;
    }

    /* Hero Section & Pencarian */
    .hero {
        text-align: center;
        margin-bottom: 40px;
    }

    .hero h1 {
        font-size: 32px;
        color: #0f172a;
        margin-bottom: 10px;
    }

    .hero p {
        color: #64748b;
        margin-bottom: 20px;
    }

    .search-form {
        display: flex;
        justify-content: center;
        gap: 10px;
        max-width: 500px;
        margin: 0 auto;
    }

    .search-form input {
        flex: 1;
        padding: 12px 15px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 14px;
        outline: none;
    }

    .search-form input:focus {
        border-color: #2563eb;
    }

    .search-form button {
        padding: 12px 24px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 6px;
        font-weight: bold;
        cursor: pointer;
    }

    .search-form button:hover {
        background: #1d4ed8;
    }

    /* Grid Buku */
    .book-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 25px;
    }

    .book-card {
        background: white;
        border-radius: 8px;
        padding: 15px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
        transition: transform 0.2s;
        display: flex;
        flex-direction: column;
    }

    .book-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, .12);
    }

    /* Gambar Cover */
    .book-cover {
        width: 100%;
        height: 280px;
        object-fit: cover;
        border-radius: 6px;
        margin-bottom: 15px;
    }

    .cover-placeholder {
        width: 100%;
        height: 280px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-radius: 6px;
        margin-bottom: 15px;
        font-weight: bold;
        padding: 20px;
    }

    /* Teks Buku */
    .book-title {
        font-size: 16px;
        font-weight: bold;
        color: #0f172a;
        margin-bottom: 5px;
        line-height: 1.3;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-author {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 15px;
        flex-grow: 1;
        /* Mendorong tombol ke bawah */
    }

    /* Tombol Detail */
    .btn-detail {
        display: block;
        text-align: center;
        background: #eff6ff;
        color: #2563eb;
        padding: 8px 0;
        border-radius: 4px;
        font-weight: bold;
        font-size: 13px;
        border: 1px solid #bfdbfe;
    }

    .btn-detail:hover {
        background: #2563eb;
        color: white;
    }

    .empty-msg {
        grid-column: 1 / -1;
        text-align: center;
        color: #64748b;
        padding: 40px;
        background: white;
        border-radius: 8px;
    }
    </style>
</head>

<body>

    <div class="container">

        <!-- Header dengan Logo UNPAM -->
        <div class="header-top">
            <div class="brand">
                <img src="assets/img/logo-unpam.png" alt="Logo UNPAM">
                <div class="brand-text">
                    <h2>Universitas Pamulang</h2>
                    <p>Program Studi Sistem Informasi</p>
                </div>
            </div>

            <?php if (isset($_SESSION['id'])): ?>
            <a href="admin/index.php" class="btn-login">Ke Dashboard Admin</a>
            <?php else: ?>
            <a href="login.php" class="btn-login">Login Admin</a>
            <?php endif; ?>
        </div>

        <!-- Hero & Pencarian -->
        <div class="hero">
            <h1>Koleksi Buku</h1>
            <p>Jelajahi koleksi buku perpustakaan kami</p>
            <form method="get" class="search-form">
                <input type="text" name="cari" placeholder="Cari judul atau penulis..."
                    value="<?= htmlspecialchars($cari) ?>">
                <button type="submit">Cari</button>
            </form>
        </div>

        <!-- Grid Buku -->
        <div class="book-grid">
            <?php if (count($buku) == 0): ?>
            <div class="empty-msg">Belum ada buku yang tersedia saat ini.</div>
            <?php endif; ?>

            <?php foreach ($buku as $b): ?>
            <div class="book-card">
                <?php if ($b['cover']): ?>
                <img src="uploads/<?= htmlspecialchars($b['cover']) ?>" alt="Cover" class="book-cover">
                <?php else: ?>
                <div class="cover-placeholder"><?= htmlspecialchars($b['judul']) ?></div>
                <?php endif; ?>

                <div class="book-title"><?= htmlspecialchars($b['judul']) ?></div>
                <div class="book-author"><?= htmlspecialchars($b['penulis']) ?></div>

                <a href="detail.php?id=<?= $b['id'] ?>" class="btn-detail">Lihat Detail</a>
            </div>
            <?php endforeach; ?>
        </div>

    </div>

</body>

</html>