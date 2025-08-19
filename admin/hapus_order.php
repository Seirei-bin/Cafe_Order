<?php
include '../db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // amankan id agar hanya angka

    // Hapus order_items terlebih dahulu (jika ada relasi)
    $conn->query("DELETE FROM order_items WHERE order_id = $id");

    // Lalu hapus dari tabel orders
    $sql = "DELETE FROM orders WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: orders.php");
        exit;
    } else {
        echo "Error menghapus pesanan: " . $conn->error;
    }
} else {
    echo "ID pesanan tidak ditemukan.";
}
?>
