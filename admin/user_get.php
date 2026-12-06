<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit;
}

// Tangkap parameter id
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Sesuaikan SELECT dan WHERE ke id
    $stmt = mysqli_prepare($koneksi, "SELECT id, nama, username FROM users WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $u = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    header('Content-Type: application/json');
    echo json_encode($u ?: ['error' => 'not found']);
}