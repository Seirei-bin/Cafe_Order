<?php
session_start();
include "../db.php";

// Ambil keranjang dari session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Update jumlah item
if(isset($_GET['update']) && isset($_GET['action'])){
    $id = $_GET['update'];
    $action = $_GET['action'];

    if(isset($_SESSION['cart'][$id])){
        if($action === 'plus'){
            $_SESSION['cart'][$id]['jumlah'] += 1;
        } elseif($action === 'minus'){
            $_SESSION['cart'][$id]['jumlah'] -= 1;
            if($_SESSION['cart'][$id]['jumlah'] <= 0){
                unset($_SESSION['cart'][$id]);
            }
        }
    }
    header("Location: cart.php");
    exit;
}

// Hapus item dari keranjang
if(isset($_GET['remove'])){
    $id = $_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit;
}

// Kosongkan keranjang
if(isset($_GET['clear'])){
    unset($_SESSION['cart']);
    header("Location: cart.php");
    exit;
}

// Hitung total
$total = 0;
foreach($cart as $item){
    $total += $item['harga'] * $item['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Keranjang - Café Étoile</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
  <h1>Keranjang Belanja</h1>
  <div class="cart-container">
    <?php if(empty($cart)): ?>
      <div class="empty-cart">
        <p>Keranjang kosong 😢</p>
        <a href="index.php" class="cart-link">Kembali ke Menu</a>
      </div>
    <?php else: ?>
      <div class="cart-wrapper">

        <!-- TABEL BELANJA -->
        <table class="cart-table">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Harga</th>
              <th>Jumlah</th>
              <th>Subtotal</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($cart as $id => $item): ?>
            <tr>
              <td><?= $item['nama'] ?></td>
              <td>Rp <?= number_format($item['harga'],0,',','.') ?></td>
              <td>
  <div class="qty-wrapper">
    <a href="?update=<?= $id ?>&action=minus" class="qty-btn">-</a>
    <span><?= $item['jumlah'] ?></span>
    <a href="?update=<?= $id ?>&action=plus" class="qty-btn">+</a>
  </div>
</td>


              <td>Rp <?= number_format($item['harga'] * $item['jumlah'],0,',','.') ?></td>
              <td><a href="?remove=<?= $id ?>" class="remove-btn">Hapus</a></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <!-- TOTAL HARGA & TOMBOL -->
        <div class="total-container">
  <p class="total">
    Total: <strong>Rp <?= number_format($total,0,',','.') ?></strong>
  </p>

  <div class="cart-actions">
    <a href="?clear=true" class="btn btn-danger">Kosongkan Keranjang</a>
    <a href="checkout.php" class="btn btn-primary">Checkout</a>
    <a href="index.php" class="btn btn-secondary">Tambah Menu Lagi</a>
  </div>
</div>
    <?php endif; ?>
  </div>
</body>
</html>
