<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit;
}

$result = mysqli_query($koneksi, "SELECT * FROM books ORDER BY id DESC");
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $id      = $row['id'];
    $judul   = htmlspecialchars($row['judul']);
    $penulis = htmlspecialchars($row['penulis']);
    $tahun   = htmlspecialchars($row['tahun_terbit']);
    $kategori = htmlspecialchars($row['kategori']);
    $stok    = (int)$row['stok'];

    // Cek Cover
    $img = $row['cover']
        ? "<img src='../uploads/{$row['cover']}' width='50' height='65' style='object-fit:cover; border-radius:4px;'>"
        : "<span style='font-size:11px; color:#999;'>No Cover</span>";

    echo "
    <tr>
        <td>{$no}</td>
        <td>{$img}</td>
        <td>
            <strong>{$judul}</strong><br>
            <small style='color:#666;'>{$penulis}</small>
        </td>
        <td>{$tahun}</td>
        <td>{$kategori}</td>
        <td>{$stok}</td>
        <td>
            <button class='btn btn-primary btn-sm editBtn' data-id='{$id}'>Edit</button>
            <button class='btn btn-danger btn-sm deleteBtn' data-id='{$id}'>Hapus</button>
        </td>
    </tr>
    ";
    $no++;
}