<?php
include '../db.php';

// Ambil semua data pesanan
$sql = "SELECT * FROM orders ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    die("Query error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Kelola Pesanan</title>
<link rel="stylesheet" href="../assets/astyle.css">
<style>
/* Modal background */
.modal {
  display: none;
  position: fixed;
  z-index: 1000;
  left: 0; top: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.6);
  justify-content: center;
  align-items: center;
}

/* Kotak modal */
.modal-content {
  background: #fff;
  padding: 20px 30px;
  border-radius: 12px;
  text-align: center;
  max-width: 350px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.2);
  animation: fadeIn 0.3s ease-in-out;
}
.modal-content h3 { margin-bottom: 15px; font-size: 18px; color: #333; }
.modal-buttons { display: flex; justify-content: space-between; margin-top: 20px; }
.modal-buttons button {
  padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold;
}
.btn-cancel { background: #ccc; color: #333; }
.btn-delete { background: #e74c3c; color: #fff; }
.btn-delete:hover { background: #c0392b; }
.btn-cancel:hover { background: #b3b3b3; }

.status-pending { background: #f39c12; color: #fff; padding: 4px 8px; border-radius: 6px; }
.status-proses   { background: #3498db; color: #fff; padding: 4px 8px; border-radius: 6px; }
.status-selesai  { background: #2ecc71; color: #fff; padding: 4px 8px; border-radius: 6px; }
.status-batal    { background: #e74c3c; color: #fff; padding: 4px 8px; border-radius: 6px; }

@keyframes fadeIn { from {opacity:0; transform:scale(0.9);} to {opacity:1; transform:scale(1);} }
</style>
</head>
<body>
<div class="dashboard-wrapper">
  <div class="sidebar">
    <h2>Admin Étoile</h2>
    <a href="dashboard.php" class="back-btn">Kembali ke Dashboard</a>
    <ul>
      <li><a href="menu.php">Kelola Menu</a></li>
      <li><a href="orders.php" class="active">Kelola Pesanan</a></li>
      <li><a href="../logout.php">Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header><h1>Kelola Pesanan</h1></header>

    <table class="menu-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Pemesan</th>
          <th>No Meja</th>
          <th>Total Harga</th>
          <th>Status</th>
          <th>Tanggal</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        while($row = $result->fetch_assoc()){
          $statusClass = "status-".$row['status'];
          echo "<tr>";
          echo "<td>".$no++."</td>";
          echo "<td>".$row['nama_customer']."</td>";
          echo "<td>".$row['nomor_meja']."</td>";
          echo "<td>Rp ".number_format($row['total_harga'],0,',','.')."</td>";
          echo "<td>
                  <form method='post' action='update_order_status.php'>
                    <input type='hidden' name='id' value='".$row['id']."'>
                    <select name='status' onchange='this.form.submit()' class='$statusClass'>
                      <option value='pending' ".($row['status']=='pending'?'selected':'').">Pending</option>
                      <option value='proses' ".($row['status']=='proses'?'selected':'').">Proses</option>
                      <option value='selesai' ".($row['status']=='selesai'?'selected':'').">Selesai</option>
                      <option value='batal' ".($row['status']=='batal'?'selected':'').">Batal</option>
                    </select>
                  </form>
                </td>";
          echo "<td>".$row['created_at']."</td>";
          echo "<td>
                  <a href='order_detail.php?id=".$row['id']."' class='edit-btn'>Detail</a>
                  <a href='javascript:void(0);' 
                     class='delete-btn' 
                     onclick='confirmDelete(\"hapus_order.php?id=".$row['id']."\", \"".$row['nama_customer']."\")'>
                     Hapus
                  </a>
                </td>";
          echo "</tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div id="deleteModal" class="modal">
  <div class="modal-content">
    <h3 id="modalText">Yakin ingin menghapus pesanan ini?</h3>
    <div class="modal-buttons">
      <button class="btn-cancel" onclick="closeModal()">Batal</button>
      <a id="confirmDelete" href="#"><button class="btn-delete">Hapus</button></a>
    </div>
  </div>
</div>

<script>
function confirmDelete(url, nama) {
  document.getElementById("deleteModal").style.display = "flex";
  document.getElementById("confirmDelete").setAttribute("href", url);
  document.getElementById("modalText").innerText = "Yakin ingin menghapus pesanan milik \"" + nama + "\"?";
}

function closeModal() {
  document.getElementById("deleteModal").style.display = "none";
}
</script>

</body>
</html>
