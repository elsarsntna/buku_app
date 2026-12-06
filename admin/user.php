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
    <title>Kelola User</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="page">
        <a href="index.php" class="btn btn-gray" style="margin-bottom:20px;">← Kembali ke Dashboard</a>

        <div class="card">
            <h3 id="formTitle">Tambah User</h3>
            <form id="userForm">
                <!-- name diubah menjadi id -->
                <input type="hidden" id="userId" name="id" value="">

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" required>
                    </div>
                    <div class="form-group">
                        <label>Username *</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group full">
                        <label>Password <span id="passHint">*</span></label>
                        <input type="password" id="password" name="password">
                        <small id="passNote" style="display:none; color:#888;">Kosongkan jika tidak ingin mengganti
                            password</small>
                    </div>
                </div>

                <div class="form-actions" style="margin-top:20px;">
                    <button type="submit" class="btn btn-success" id="submitBtn">Simpan</button>
                    <button type="button" class="btn btn-gray" id="cancelBtn" style="display:none;">Batal Edit</button>
                </div>
            </form>
        </div>

        <div class="card">
            <h3>Daftar User</h3>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Password</th>
                            <th style="width:150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="userTable">
                        <tr>
                            <td colspan="5" style="text-align:center;">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    const currentUserId = <?= (int)$_SESSION['id'] ?>;

    function loadData() {
        fetch('user_read.php')
            .then(r => r.text())
            .then(html => {
                document.getElementById('userTable').innerHTML = html;
                attachHandlers();
            });
    }

    function attachHandlers() {
        document.querySelectorAll('.editBtn').forEach(b => b.addEventListener('click', () => editUser(b.dataset.id)));
        document.querySelectorAll('.deleteBtn').forEach(b => b.addEventListener('click', () => deleteUser(b.dataset
            .id)));
    }

    function editUser(id) {
        fetch('user_get.php?id=' + id) // Ubah parameter menjadi id
            .then(r => r.json())
            .then(data => {
                document.getElementById('userId').value = data.id; // Ubah ke data.id
                document.getElementById('nama').value = data.nama;
                document.getElementById('username').value = data.username;
                document.getElementById('password').value = '';

                document.getElementById('formTitle').innerText = 'Edit User';
                document.getElementById('submitBtn').innerText = 'Update';
                document.getElementById('cancelBtn').style.display = 'inline-block';

                document.getElementById('passHint').style.display = 'none';
                document.getElementById('passNote').style.display = 'block';

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
    }

    function deleteUser(id) {
        if (id == currentUserId) {
            alert('Anda tidak bisa menghapus akun Anda sendiri yang sedang login!');
            return;
        }
        if (!confirm('Yakin hapus user ini?')) return;

        const fd = new FormData();
        fd.append('id', id); // Ubah form data key menjadi id
        fetch('user_delete.php', {
                method: 'POST',
                body: fd
            })
            .then(r => r.text())
            .then(msg => {
                alert(msg);
                loadData();
            });
    }

    document.getElementById('userForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const id = document.getElementById('userId').value;
        const url = id ? 'user_update.php' : 'user_add.php';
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

    document.getElementById('cancelBtn').addEventListener('click', resetForm);

    function resetForm() {
        document.getElementById('userForm').reset();
        document.getElementById('userId').value = '';
        document.getElementById('formTitle').innerText = 'Tambah User';
        document.getElementById('submitBtn').innerText = 'Simpan';
        document.getElementById('cancelBtn').style.display = 'none';
        document.getElementById('passHint').style.display = 'inline';
        document.getElementById('passNote').style.display = 'none';
    }

    loadData();
    </script>
</body>

</html>