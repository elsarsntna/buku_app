<?php
session_start();
include '../koneksi.php';

// Cek Login
if (!isset($_SESSION['id'])) {
    header('Location: ../login.php');
    exit;
}

// Cek parameter type dari URL
$type = isset($_GET['type']) ? $_GET['type'] : '';

// ==========================================
// TAMPILAN PILIHAN (Jika belum pilih tipe)
// ==========================================
if ($type == '') {
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan PDF</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="page">

        <!-- HEADER LENGKAP (Kiri: Logo, Kanan: User & Logout) -->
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
                    Halo, <b><?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?></b>
                </div>
                <a href="../logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <!-- Kotak Pilihan Laporan -->
        <div class="card" style="margin: 40px auto; text-align:center;">
            <h2 style="margin-bottom:10px;">Cetak Laporan PDF</h2>
            <p style="color:#666; margin-bottom:30px;">Silakan pilih jenis laporan yang ingin Anda cetak.</p>

            <div style="display:flex; justify-content:center; gap:15px;">
                <a href="laporan_pdf.php?type=buku" target="_blank" class="btn btn-primary">Laporan Data Buku</a>
                <a href="laporan_pdf.php?type=user" target="_blank" class="btn btn-success">Laporan Data User</a>
            </div>

            <p style="margin-top:40px;">
                <a href="index.php" class="btn btn-gray" style="margin-bottom:20px;">← Kembali ke Dashboard</a>
            </p>
        </div>

    </div>
</body>

</html>
<?php
    exit;
}

// ==========================================
// PROSES GENERATE PDF DENGAN DOMPDF
// ==========================================
require '../vendor/autoload.php';

use Dompdf\Dompdf;

$html = '';
$filename = '';

// --- LOGIKA JIKA MEMILIH LAPORAN BUKU ---
if ($type == 'buku') {
    $query = "SELECT * FROM books ORDER BY judul ASC";
    $result = mysqli_query($koneksi, $query);

    $html = '
    <h2 style="text-align:center;margin-bottom:4px;">Laporan Data Buku</h2>
    <p style="text-align:center;color:#64748b;font-size:12px;margin-bottom:24px;">Perpustakaan UNPAM — Dicetak: ' . date('d-m-Y H:i') . '</p>
    <table border="1" cellspacing="0" cellpadding="6" width="100%" style="border-collapse:collapse;font-size:11px;">
      <thead style="background:#f1f5f9;">
        <tr>
          <th style="width:30px;">No</th>
          <th>Judul</th>
          <th>Penulis</th>
          <th>Penerbit</th>
          <th style="width:45px;">Tahun</th>
          <th>Kategori</th>
          <th>ISBN</th>
          <th style="width:40px;">Stok</th>
        </tr>
      </thead>
      <tbody>';

    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $html .= '<tr>
            <td>' . $no++ . '</td>
            <td>' . htmlspecialchars($row['judul']) . '</td>
            <td>' . htmlspecialchars($row['penulis']) . '</td>
            <td>' . htmlspecialchars($row['penerbit']) . '</td>
            <td>' . htmlspecialchars($row['tahun_terbit']) . '</td>
            <td>' . htmlspecialchars($row['kategori']) . '</td>
            <td>' . htmlspecialchars($row['isbn']) . '</td>
            <td>' . (int)$row['stok'] . '</td>
        </tr>';
    }
    $html .= '</tbody></table>';
    $filename = 'laporan-buku-' . date('Ymd') . '.pdf';
}
// --- LOGIKA JIKA MEMILIH LAPORAN USER ---
elseif ($type == 'user') {
    $query = "SELECT * FROM users ORDER BY nama ASC";
    $result = mysqli_query($koneksi, $query);

    $html = '
    <h2 style="text-align:center;margin-bottom:4px;">Laporan Data User</h2>
    <p style="text-align:center;color:#64748b;font-size:12px;margin-bottom:24px;">Perpustakaan UNPAM — Dicetak: ' . date('d-m-Y H:i') . '</p>
    <table border="1" cellspacing="0" cellpadding="8" width="100%" style="border-collapse:collapse;font-size:12px;">
      <thead style="background:#f1f5f9;">
        <tr>
          <th style="width:50px;">No</th>
          <th>Nama Lengkap</th>
          <th>Username</th>
        </tr>
      </thead>
      <tbody>';

    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $html .= '<tr>
            <td>' . $no++ . '</td>
            <td>' . htmlspecialchars($row['nama']) . '</td>
            <td>' . htmlspecialchars($row['username']) . '</td>
        </tr>';
    }
    $html .= '</tbody></table>';
    $filename = 'laporan-user-' . date('Ymd') . '.pdf';
}

// --- RENDER KE PDF ---
$dompdf = new Dompdf();
$options = new \Dompdf\Options();
$options->set('isRemoteEnabled', true);
$dompdf->setOptions($options);

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

// Tampilkan di browser
$dompdf->stream($filename, ['Attachment' => false]);
exit;