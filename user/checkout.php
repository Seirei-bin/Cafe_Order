<?php
session_start();
include "../db.php";

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if(empty($cart)){
    header("Location: cart.php");
    exit;
}

// Hitung total
$total = 0;
foreach($cart as $item){
    $total += $item['harga'] * $item['jumlah'];
}

if(isset($_POST['submit'])){
    $nama = htmlspecialchars($_POST['nama']);
    $meja = (int)$_POST['meja'];
    $total_harga = $total;
    $status = 'pending';

    // 1️⃣ Insert ke orders
    $stmt = $conn->prepare("INSERT INTO orders (nama_customer, nomor_meja, total_harga, status, created_at) VALUES (?, ?, ?, ?, NOW())");
$stmt->bind_param("siis", $nama, $meja, $total_harga, $status);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

foreach($_SESSION['cart'] as $item){
    $stmt = $conn->prepare("INSERT INTO orders_items (order_id, menu_id, jumlah, harga) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiii", $order_id, $item['id'], $item['jumlah'], $item['harga']);
    $stmt->execute();
    $stmt->close();
}


    // 3️⃣ Kosongkan keranjang & simpan info checkout untuk success.php
    unset($_SESSION['cart']);
    $_SESSION['checkout'] = ['nama'=>$nama,'meja'=>$meja,'total'=>$total_harga];

    // 4️⃣ Redirect ke success
    header("Location: success.php");
    exit;
}
?>




<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Checkout - Café Étoile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <h1>Bayar Yuk !!</h1>

  <form action="" method="POST" class="checkout-form">
    <label for="nama">Nama:</label>
    <input type="text" name="nama" id="nama" required>

    <label for="meja">Nomor Meja:</label>
    <input type="number" name="meja" id="meja" required min="1">

    <label for="total">Total Harga:</label>
    <input type="text" name="total" id="total" value="Rp <?= number_format($total,0,',','.') ?>" readonly>

    <button type="submit" name="submit" class="checkout-btn">BAYAR !!!</button>
  </form>

  <a href="cart.php" class="cart-link">Kembali ke Keranjang</a>
</body>
</html>
