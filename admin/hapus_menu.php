<?php
include '../db.php'; // kalau hapus_menu.php ada di admin/

if (!isset($_GET['id'])) {
    die("ID menu tidak ditemukan.");
}

$id = intval($_GET['id']);
$sql = "DELETE FROM menu WHERE id=$id";

if ($conn->query($sql)) {
    header("Location: menu.php");
    exit;
} else {
    echo "Gagal hapus: " . $conn->error;
}
?>
