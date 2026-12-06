<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    http_response_code(403);
    exit;
}

// Urutkan berdasarkan id
$result = mysqli_query($koneksi, "SELECT * FROM users ORDER BY id ASC");
$no = 1;

while ($row = mysqli_fetch_assoc($result)) {
    $id       = $row['id']; 
    $nama     = htmlspecialchars($row['nama']);
    $username = htmlspecialchars($row['username']);
    $pass_mask = "••••••••";

    $is_self = ($id == $_SESSION['id']);

    $btn_hapus = $is_self
        ? "<i style='font-size:12px; color:#999;'>Akun Anda</i>"
        : "<button class='btn btn-danger btn-sm deleteBtn' data-id='{$id}'>Hapus</button>";

    echo "
    <tr>
        <td>{$no}</td>
        <td><strong>{$nama}</strong></td>
        <td>{$username}</td>
        <td>{$pass_mask}</td>
        <td>
            <button class='btn btn-primary btn-sm editBtn' data-id='{$id}'>Edit</button>
            {$btn_hapus}
        </td>
    </tr>
    ";
    $no++;
}