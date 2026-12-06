<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM books WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $b = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    header('Content-Type: application/json');
    echo json_encode($b ?: ['error' => 'not found']);
}