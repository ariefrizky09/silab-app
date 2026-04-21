<?php
session_start();
require_once 'config/database.php';
require_once 'models/BarangModel.php';
require_once 'models/AuthModel.php';

// --- LOGIKA ACTION (Hapus & Tambah) ---

// 1. Cek Proses Login
if (isset($_GET['action']) && $_GET['action'] == 'login_proses') {
    $user = loginUser($_POST['username'], $_POST['password']);
    if ($user) {
        $_SESSION['user'] = $user;
        header("Location: index.php");
        exit;
    } else {
        header("Location: index.php?page=login&pesan=gagal");
        exit;
    }
}

// 2. Cek Logout
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php?page=login");
    exit;
}

// 3. Cek Hapus Barang
if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    $id = $_GET['id'];
    deleteBarang($id);
    header("Location: index.php?page=home&pesan=terhapus");
    exit;
}

// 4. Cek Simpan Barang (Tambah)
if (isset($_POST['simpan_barang'])) {
    addBarang($_POST['nama'], $_POST['id_kat'], $_POST['stok'], $_POST['kondisi']);
    header("Location: index.php?page=home&pesan=tersimpan");
    exit;
}

// --- LOGIKA TAMPILAN (View) ---
$page = $_GET['page'] ?? 'home';

if (!isset($_SESSION['user']) && $page != 'login') {
    header("Location: index.php?page=login");
    exit;
}

if ($page == 'login') {
    include 'views/login.php';
} else {
    include 'views/layouts/header.php';
    
    if ($page == 'tambah') {
        // Tampilkan form tambah
        ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card p-4 shadow-sm">
                    <h4>Tambah Barang Baru</h4>
                    <form method="POST" action="index.php"> <div class="mb-3">
                            <label>Nama Barang</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Kategori (1:Hardware, 2:Kabel)</label>
                            <input type="number" name="id_kat" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Stok</label>
                            <input type="number" name="stok" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Kondisi</label>
                            <select name="kondisi" class="form-control">
                                <option value="Baik">Baik</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                        <button type="submit" name="simpan_barang" class="btn btn-success">Simpan Barang</button>
                        <a href="index.php" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
        <?php
    } else {
        include 'views/barang/index.php';
    }
    
    include 'views/layouts/footer.php';
}