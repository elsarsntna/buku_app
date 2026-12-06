<?php
session_start();
include '../koneksi.php';
if (!isset($_SESSION['id'])) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Kelola Buku</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
    /* Sedikit style tambahan agar gambar terlihat rapi */
    .preview-img {
        max-width: 100px;
        margin-top: 10px;
        display: none;
    }
    </style>
</head>

<body>
    <div class="page">
        <a href="index.php" class="btn btn-gray" style="margin-bottom:20px;">← Kembali ke Dashboard</a>

        <div class="card">
            <h3 id="formTitle">Tambah Buku</h3>
            <form id="bukuForm" enctype="multipart/form-data">
                <input type="hidden" id="bukuId" name="id" value="">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Judul *</label>
                        <input type="text" id="judul" name="judul" required>
                    </div>
                    <div class="form-group">
                        <label>Penulis *</label>
                        <input type="text" id="penulis" name="penulis" required>
                    </div>
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" id="penerbit" name="penerbit">
                    </div>
                    <div class="form-group">
                        <label>Tahun Terbit</label>
                        <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="2100">
                    </div>
                    <div class="form-group">
                        <label>ISBN</label>
                        <input type="text" id="isbn" name="isbn">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <input type="text" id="kategori" name="kategori">
                    </div>
                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" id="stok" name="stok" value="1" min="0">
                    </div>
                    <div class="form-group">
                        <label>Cover Buku (JPG/PNG)</label>
                        <input type="file" id="cover" name="cover" accept="image/*" onchange="previewImage(this)">
                        <img id="imgPreview" class="preview-img" alt="Preview">
                        <small id="coverNote" style="color:#888;"></small>
                    </div>
                    <div class="form-group full">
                        <label>Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>
                </div>

                <div class="form-actions" style="margin-top:20px;">
                    <button type="submit" class="btn btn-success" id="submitBtn">Simpan</button>
                    <button type="button" class="btn btn-gray" id="cancelBtn" style="display:none;">Batal Edit</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h3>Daftar Buku</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Judul / Penulis</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bukuTable">
                        <tr>
                            <td colspan="7" style="text-align:center;">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    // Load Data Tabel
    function loadData() {
        fetch('buku_read.php')
            .then(r => r.text())
            .then(html => {
                document.getElementById('bukuTable').innerHTML = html;
                attachHandlers();
            });
    }

    // Pasang event edit & hapus pada tombol
    function attachHandlers() {
        document.querySelectorAll('.editBtn').forEach(b => b.addEventListener('click', () => editBuku(b.dataset.id)));
        document.querySelectorAll('.deleteBtn').forEach(b => b.addEventListener('click', () => deleteBuku(b.dataset
            .id)));
    }

    // Preview gambar saat upload
    function previewImage(input) {
        const img = document.getElementById('imgPreview');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                img.src = e.target.result;
                img.style.display = 'block';
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            img.style.display = 'none';
        }
    }

    // Ambil data 1 buku untuk diedit
    function editBuku(id) {
        fetch('buku_get.php?id=' + id)
            .then(r => r.json())
            .then(data => {
                document.getElementById('bukuId').value = data.id;
                document.getElementById('judul').value = data.judul;
                document.getElementById('penulis').value = data.penulis;
                document.getElementById('penerbit').value = data.penerbit || '';
                document.getElementById('tahun_terbit').value = data.tahun_terbit || '';
                document.getElementById('isbn').value = data.isbn || '';
                document.getElementById('kategori').value = data.kategori || '';
                document.getElementById('stok').value = data.stok;
                document.getElementById('deskripsi').value = data.deskripsi || '';

                // Reset input file & preview
                document.getElementById('cover').value = '';
                document.getElementById('imgPreview').style.display = 'none';

                if (data.cover) {
                    document.getElementById('coverNote').innerText = "Cover saat ini: " + data.cover +
                        " (kosongkan jika tidak diganti)";
                } else {
                    document.getElementById('coverNote').innerText = "";
                }

                document.getElementById('formTitle').innerText = 'Edit Buku';
                document.getElementById('submitBtn').innerText = 'Update';
                document.getElementById('cancelBtn').style.display = 'inline-block';
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
    }

    // Hapus Buku
    function deleteBuku(id) {
        if (!confirm('Yakin hapus buku ini?')) return;
        const fd = new FormData();
        fd.append('id', id);
        fetch('buku_delete.php', {
                method: 'POST',
                body: fd
            })
            .then(r => r.text())
            .then(msg => {
                alert(msg);
                loadData();
            });
    }

    // Submit Form (Tambah / Update)
    document.getElementById('bukuForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('bukuId').value;
        const url = id ? 'buku_update.php' : 'buku_add.php';
        const fd = new FormData(this);

        fetch(url, {
                method: 'POST',
                body: fd
            })
            .then(r => r.text())
            .then(msg => {
                alert(msg);
                if (msg.includes('berhasil')) {
                    resetForm();
                    loadData();
                }
            });
    });

    // Batal Edit
    document.getElementById('cancelBtn').addEventListener('click', resetForm);

    function resetForm() {
        document.getElementById('bukuForm').reset();
        document.getElementById('bukuId').value = '';
        document.getElementById('imgPreview').style.display = 'none';
        document.getElementById('coverNote').innerText = '';
        document.getElementById('formTitle').innerText = 'Tambah Buku';
        document.getElementById('submitBtn').innerText = 'Simpan';
        document.getElementById('cancelBtn').style.display = 'none';
    }

    // Jalankan saat halaman dibuka
    loadData();
    </script>
</body>

</html>