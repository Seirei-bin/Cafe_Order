<?php
include '../db.php';

// Tangkap ID order dari URL
if(!isset($_GET['id'])){
    die("ID pesanan tidak ada.");
}
$order_id = intval($_GET['id']);

// Ambil data order
$sql_order = "SELECT * FROM orders WHERE id = $order_id";
$result_order = $conn->query($sql_order);
if(!$result_order || $result_order->num_rows == 0){
    die("Pesanan tidak ditemukan.");
}
$order = $result_order->fetch_assoc();

// Ambil item pesanan
$sql_items = "SELECT oi.jumlah, m.harga AS harga, m.name 
              FROM orders_items oi 
              JOIN menu m ON oi.menu_id = m.id 
              WHERE oi.order_id = $order_id";
$result_items = $conn->query($sql_items);
if(!$result_items){
    die("Query Error: ".$conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Detail Pesanan</title>
  <link rel="stylesheet" href="../assets/astyle.css?v=<?php echo time(); ?>">
</head>
<body>
<div class="dashboard-wrapper">
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Étoile</h2>
    <a href="orders.php" class="back-btn">Kembali ke Pesanan</a>
    <ul>
      <li><a href="menu.php">Kelola Menu</a></li>
      <li><a href="orders.php" class="active">Kelola Pesanan</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </div>

  <!-- Main content -->
  <div class="main-content">
    <header><h1>Detail Pesanan #<?php echo $order['id']; ?></h1></header>

    <div class="order-info">
  <p><b>Nama Pemesan:</b> <?php echo $order['nama_customer']; ?></p>
  <p><b>No Meja:</b> <?php echo $order['nomor_meja']; ?></p>
  <p><b>Status:</b> <?php echo $order['status']; ?></p>
  <p><b>Tanggal:</b> <?php echo $order['created_at']; ?></p>
</div>


    <h3>Item Pesanan</h3>
    <table class="menu-table">
      <thead>
        <tr>
          <th>Menu</th>
          <th>Harga</th>
          <th>Jumlah</th>
          <th>Subtotal</th>
        </tr>
      </thead>
      <tbody>
      <?php 
      $total = 0;
      while ($row = $result_items->fetch_assoc()) {
        $subtotal = $row['harga'] * $row['jumlah'];
        $total += $subtotal;
        echo "<tr>
                <td>{$row['name']}</td>
                <td>Rp ".number_format($row['harga'],0,',','.')."</td>
                <td>{$row['jumlah']}</td>
                <td>Rp ".number_format($subtotal,0,',','.')."</td>
              </tr>";
      }
      ?>
      <tr>
        <td colspan="3"><b>Total</b></td>
        <td><b>Rp <?php echo number_format($total,0,',','.'); ?></b></td>
      </tr>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
