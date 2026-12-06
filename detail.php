<?php
include 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($koneksi, "SELECT * FROM books WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$b = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$b) {
    die('Buku tidak ditemukan.');
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($b['judul']) ?> - Perpustakaan</title>
    <!-- Tetap panggil style.css, tapi kita tambahkan style internal di bawahnya -->
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
    /* CSS DARURAT: Memastikan halaman ini rapi meskipun style.css bermasalah */
    body {
        font-family: Arial, Helvetica, sans-serif;
        background-color: #f1f5f9;
        color: #1e293b;
        margin: 0;
        padding: 0;
        line-height: 1.5;
    }

    .container-detail {
        max-width: 1000px;
        margin: 30px auto;
        padding: 0 20px;
    }

    .btn-kembali {
        display: inline-block;
        padding: 8px 16px;
        background: white;
        color: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
        margin-bottom: 20px;
    }

    .btn-kembali:hover {
        background: #eff6ff;
    }

    .card-detail {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    .layout-grid {
        display: grid;
        grid-template-columns: 260px 1fr;
        gap: 40px;
        align-items: start;
    }

    /* Tampilan Gambar Cover */
    .gambar-cover {
        width: 100%;
        height: auto;
        max-height: 400px;
        object-fit: cover;
        border-radius: 8px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    /* Teks jika tidak ada gambar */
    .cover-teks {
        width: 100%;
        height: 350px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-radius: 8px;
        font-weight: bold;
        font-size: 18px;
        padding: 20px;
        box-sizing: border-box;
    }

    /* Teks Informasi */
    .info-buku h1 {
        font-size: 28px;
        margin: 0 0 5px 0;
        color: #0f172a;
    }

    .info-buku .penulis {
        font-size: 16px;
        color: #64748b;
        margin-bottom: 25px;
    }

    .list-info {
        margin-bottom: 25px;
        font-size: 15px;
    }

    .list-info div {
        margin-bottom: 10px;
        display: flex;
    }

    .list-info div strong {
        width: 120px;
        flex-shrink: 0;
        color: #0f172a;
    }

    .badge-stok {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
    }

    .badge-habis {
        background: #fee2e2;
        color: #991b1b;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: bold;
    }

    .area-deskripsi h3 {
        margin: 0 0 10px 0;
        color: #0f172a;
        font-size: 18px;
    }

    .area-deskripsi p {
        margin: 0;
        font-size: 15px;
        color: #475569;
        line-height: 1.8;
    }

    /* Responsif untuk HP */
    @media (max-width: 768px) {
        .layout-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .gambar-cover {
            max-width: 250px;
            margin: 0 auto;
            display: block;
        }
    }
    </style>
</head>

<body>

    <div class="container-detail">

        <!-- Tombol Kembali -->
        <a href="index.php" class="btn-kembali">← Kembali ke Koleksi</a>

        <!-- Kotak Putih Utama -->
        <div class="card-detail">
            <div class="layout-grid">

                <!-- Kiri: Gambar Cover -->
                <div>
                    <?php if ($b['cover']): ?>
                    <img src="uploads/<?= htmlspecialchars($b['cover']) ?>" alt="Cover Buku" class="gambar-cover">
                    <?php else: ?>
                    <div class="cover-teks"><?= htmlspecialchars($b['judul']) ?></div>
                    <?php endif; ?>
                </div>

                <!-- Kanan: Informasi Buku -->
                <div class="info-buku">
                    <h1><?= htmlspecialchars($b['judul']) ?></h1>
                    <div class="penulis">oleh <?= htmlspecialchars($b['penulis']) ?></div>

                    <div class="list-info">
                        <div><strong>Penerbit:</strong> <span><?= htmlspecialchars($b['penerbit'] ?: '-') ?></span>
                        </div>
                        <div><strong>Tahun Terbit:</strong>
                            <span><?= htmlspecialchars($b['tahun_terbit'] ?: '-') ?></span></div>
                        <div><strong>ISBN:</strong> <span><?= htmlspecialchars($b['isbn'] ?: '-') ?></span></div>
                        <div><strong>Kategori:</strong> <span><?= htmlspecialchars($b['kategori'] ?: '-') ?></span>
                        </div>
                        <div>
                            <strong>Stok:</strong>
                            <?php if ($b['stok'] > 0): ?>
                            <span class="badge-stok">Tersedia (<?= (int)$b['stok'] ?>)</span>
                            <?php else: ?>
                            <span class="badge-habis">Habis</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="area-deskripsi">
                        <h3>Deskripsi</h3>
                        <p><?= $b['deskripsi'] ? nl2br(htmlspecialchars($b['deskripsi'])) : 'Belum ada deskripsi untuk buku ini.' ?>
                        </p>
                    </div>
                </div>

            </div>
        </div>

    </div>

</body>

</html>