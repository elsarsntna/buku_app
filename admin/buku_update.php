<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id           = (int)$_POST['id'];
    $judul        = trim($_POST['judul']);
    $penulis      = trim($_POST['penulis']);
    $penerbit     = trim($_POST['penerbit']);
    $tahun_terbit = $_POST['tahun_terbit'] ?: null;
    $isbn         = trim($_POST['isbn']);
    $kategori     = trim($_POST['kategori']);
    $stok         = (int)$_POST['stok'];
    $deskripsi    = trim($_POST['deskripsi']);

    if ($id <= 0 || $judul == '' || $penulis == '') {
        echo "Data tidak valid";
        exit;
    }

    // Ambil data cover lama
    $stmt = mysqli_prepare($koneksi, "SELECT cover FROM books WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $old = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    $cover_name = $old['cover'];

    // Cek jika user upload cover baru
    if (!empty($_FILES['cover']['name'])) {
        $ext = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $cover_baru = uniqid() . '.' . $ext;
            if (move_uploaded_file($_FILES['cover']['tmp_name'], '../uploads/' . $cover_baru)) {
                // Hapus file cover lama jika ada
                if ($cover_name && file_exists('../uploads/' . $cover_name)) {
                    unlink('../uploads/' . $cover_name);
                }
                $cover_name = $cover_baru;
            }
        } else {
            echo "Format cover harus JPG/PNG/WEBP";
            exit;
        }
    }

    // Query Update
    $stmt = mysqli_prepare($koneksi, "UPDATE books SET 
        judul=?, penulis=?, penerbit=?, tahun_terbit=?, isbn=?, kategori=?, stok=?, deskripsi=?, cover=? 
        WHERE id=?");

    // PERBAIKAN DI SINI:
    mysqli_stmt_bind_param(
        $stmt,
        "ssssssissi",
        $judul,
        $penulis,
        $penerbit,
        $tahun_terbit,
        $isbn,
        $kategori,
        $stok,
        $deskripsi,
        $cover_name,
        $id
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Data berhasil diupdate";
    } else {
        echo "Error: " . mysqli_error($koneksi);
    }
}