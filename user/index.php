<?php
session_start();
include "../db.php";

// Ambil kategori dari URL, default "semua"
$kategori = isset($_GET['kategori']) ? strtolower($_GET['kategori']) : 'semua';

// Query menu sesuai kategori
$sql = "SELECT * FROM menu";
if($kategori != 'semua'){
    $sql .= " WHERE LOWER(kategori) = '$kategori'";
}
$result = $conn->query($sql);

// Tambah ke keranjang
// Tambah ke keranjang
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $id = $_POST['id'];
    $nama = $_POST['name'];
    $harga = $_POST['harga'];
    $jumlah = 1; // default jumlah = 1

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['jumlah'] += $jumlah;
    } else {
        $_SESSION['cart'][$id] = [
            'id' => $id,        // ⚡ tambahkan id menu
            'nama' => $nama,
            'harga' => $harga,
            'jumlah' => $jumlah
        ];
    }

    header("Location: index.php?kategori=$kategori");
    exit;
}


?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Café Étoile</title>
  <link rel="stylesheet" href="style.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

</head>
<body>
<h1>Café Étoile</h1>
<p>“Étoile – Savor the Moment”</p>

<!-- Keranjang di tengah -->
<div class="cart-container">
  <a href="cart.php" class="cart-link">🛒 Lihat Keranjang</a>
</div>

<!-- Filter kategori / judul kategori -->
<div class="kategori-filter">
  <a href="?kategori=semua" class="<?= ($kategori=='semua') ? 'active' : '' ?>">Semua</a>
  <a href="?kategori=Makanan" class="<?= (strtolower($kategori)=='makanan') ? 'active' : '' ?>">Makanan</a>
  <a href="?kategori=Minuman" class="<?= (strtolower($kategori)=='minuman') ? 'active' : '' ?>">Minuman</a>
</div>


  <h2><?= $kategori=='Semua'?'Menu Café':$kategori ?></h2>

  <div class="menu-container">
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="menu-card">
  <span class="badge"><?= $row['kategori'] ?></span>
  <img src="../admin/uploads/<?= $row['image'] ?>" alt="<?= $row['name'] ?>">
  <h3><?= $row['name'] ?></h3>
  <p><?= $row['deskripsi'] ?></p>
  <strong>Rp <?= number_format($row['harga'],0,',','.') ?></strong>
  <form method="post">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <input type="hidden" name="name" value="<?= $row['name'] ?>">
    <input type="hidden" name="harga" value="<?= $row['harga'] ?>">
    <button type="submit">Tambah ke Keranjang</button>
  </form>
</div>

    <?php endwhile; ?>
  </div>
</body>
</html>
