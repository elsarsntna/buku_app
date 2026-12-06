<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tangkap POST 'id'
    $id = (int)$_POST['id'];

    if ($id <= 0) {
        echo "ID tidak valid";
        exit;
    }

    if ($id == $_SESSION['id']) {
        echo "Anda tidak bisa menghapus akun sendiri!";
        exit;
    }

    $stmt = mysqli_prepare($koneksi, "DELETE FROM books WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "User berhasil dihapus";
    } else {
        echo "Data gagal dihapus";
    }
}