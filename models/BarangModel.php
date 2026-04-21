<?php
require_once __DIR__ . '/../config/database.php';

function getAllBarang() {
    global $conn;
    $query = "SELECT barang.*, kategori.nama_kategori 
              FROM barang 
              JOIN kategori ON barang.id_kategori = kategori.id_kategori";
    return mysqli_query($conn, $query);
}

function addBarang($nama, $id_kat, $stok, $kondisi) {
    global $conn;
    $query = "INSERT INTO barang (nama_barang, id_kategori, stok, kondisi) 
              VALUES ('$nama', '$id_kat', '$stok', '$kondisi')";
    return mysqli_query($conn, $query);
}

function deleteBarang($id) {
    global $conn;
    return mysqli_query($conn, "DELETE FROM barang WHERE id_barang = $id");
}
?>