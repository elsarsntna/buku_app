<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];

    if ($id <= 0) {
        echo "ID tidak valid";
        exit;
    }

    // Ambil nama file cover untuk dihapus dari folder
    $stmt = mysqli_prepare($koneksi, "SELECT cover FROM books WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $b = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    if ($b && $b['cover'] && file_exists('../uploads/' . $b['cover'])) {
        unlink('../uploads/' . $b['cover']);
    }

    // Hapus data dari database
    $stmt = mysqli_prepare($koneksi, "DELETE FROM books WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "Data berhasil dihapus";
    } else {
        echo "Data gagal dihapus";
    }
}