<?php
session_start();

if(!isset($_SESSION['checkout'])){
    header("Location: cart.php");
    exit;
}

$checkout = $_SESSION['checkout'];
// Setelah ditampilkan, bisa dihapus dari session kalau ingin
// unset($_SESSION['checkout']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terima Kasih - Café Étoile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="success-container" style="text-align:center; margin-top:50px;">
        <h1>Terima Kasih, <?= $checkout['nama'] ?>!</h1>
        <p>Pesanan Anda untuk <strong>Meja <?= $checkout['meja'] ?></strong> telah kami terima.</p>
        <p>Total pembayaran: <strong>Rp <?= number_format($checkout['total'],0,',','.') ?></strong></p>
        <p>Silakan lakukan pembayaran di kasir.</p>

        <a href="index.php" class="cart-link">Kembali ke Menu</a>
    </div>
</body>
</html>
