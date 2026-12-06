<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Tangkap POST 'id'
    $id       = (int)$_POST['id'];
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if ($id <= 0 || $nama == '' || $username == '') {
        echo "Data tidak valid";
        exit;
    }

    // Cek bentrok username, kecuali dengan ID diri sendiri
    $stmt = mysqli_prepare($koneksi, "SELECT id FROM users WHERE username = ? AND id != ?");
    mysqli_stmt_bind_param($stmt, "si", $username, $id);
    mysqli_stmt_execute($stmt);
    if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
        echo "Username sudah digunakan oleh user lain";
        exit;
    }

    if ($password != '') {
        if (strlen($password) < 6) {
            echo "Password baru minimal 6 karakter";
            exit;
        }
        $hash_pass = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($koneksi, "UPDATE users SET nama=?, username=?, password=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "sssi", $nama, $username, $hash_pass, $id);
    } else {
        $stmt = mysqli_prepare($koneksi, "UPDATE users SET nama=?, username=? WHERE id=?");
        mysqli_stmt_bind_param($stmt, "ssi", $nama, $username, $id);
    }

    if (mysqli_stmt_execute($stmt)) {
        if ($id == $_SESSION['id']) {
            $_SESSION['nama'] = $nama;
        }
        echo "Data berhasil diupdate";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}