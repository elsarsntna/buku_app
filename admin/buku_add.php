<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul        = trim($_POST['judul']);
    $penulis      = trim($_POST['penulis']);
    $penerbit     = trim($_POST['penerbit']);
    $tahun_terbit = $_POST['tahun_terbit'] ?: null;
    $isbn         = trim($_POST['isbn']);
    $kategori     = trim($_POST['kategori']);
    $stok         = (int)$_POST['stok'];
    $deskripsi    = trim($_POST['deskripsi']);
    $cover_name   = null;

    if ($judul == '' || $penulis == '') {
        echo "Judul dan Penulis wajib diisi";
        exit;
    }

    // Proses Upload Cover
    if (!empty($_FILES['cover']['name'])) {
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $cover_name = uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['cover']['tmp_name'], '../uploads/' . $cover_name);
        } else {
            echo "Format cover harus JPG/PNG/WEBP";
            exit;
        }
    }

    // Query Insert (mysqli prepared statement)
    $stmt = mysqli_prepare($koneksi, "INSERT INTO books 
        (judul, penulis, penerbit, tahun_terbit, isbn, kategori, stok, deskripsi, cover) 
        VALUES (?,?,?,?,?,?,?,?,?)");

    // s = string, i = integer (stok)
    mysqli_stmt_bind_param(
        $stmt,
        "ssssssiss",
        $judul,
        $penulis,
        $penerbit,
        $tahun_terbit,
        $isbn,
        $kategori,
        $stok,
        $deskripsi,
        $cover_name
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Data berhasil disimpan";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}