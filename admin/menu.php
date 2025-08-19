<?php
include '../db.php';

// Query semua menu
$sql = "SELECT * FROM menu ORDER BY id ASC";
$result = $conn->query($sql);
if (!$result) {
    die("Query gagal: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Menu</title>
    <link rel="stylesheet" href="../assets/astyle.css">
    <style>
        /* Modal */
        .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); justify-content: center; align-items: center; }
        .modal-content { background: #fff; padding: 20px 30px; border-radius: 12px; text-align: center; max-width: 350px; box-shadow: 0 4px 12px rgba(0,0,0,0.2); animation: fadeIn 0.3s ease-in-out; }
        .modal-content h3 { margin-bottom: 15px; font-size: 18px; color: #333; }
        .modal-buttons { display: flex; justify-content: space-between; margin-top: 20px; }
        .modal-buttons button { padding: 8px 16px; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; }
        .btn-cancel { background: #ccc; color: #333; }
        .btn-delete { background: #e74c3c; color: #fff; }
        .btn-delete:hover { background: #c0392b; }
        .btn-cancel:hover { background: #b3b3b3; }
        @keyframes fadeIn { from {opacity: 0; transform: scale(0.9);} to {opacity: 1; transform: scale(1);} }
    </style>
</head>
<body>
<div class="dashboard-wrapper">
    <div class="sidebar">
        <h2>Admin Étoile</h2>
        <a href="dashboard.php" class="back-btn">Kembali ke Dashboard</a>
        <ul>
            <li><a href="menu.php" class="active">Kelola Menu</a></li>
            <li><a href="orders.php">Kelola Pesanan</a></li>
            <li><a href="../logout.php">Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header><h1>Kelola Menu</h1></header>

        <a href="add_menu.php" class="add-btn">Tambah Menu</a>

        <table class="menu-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Kategori</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                while($row = $result->fetch_assoc()){
                    echo "<tr>";
                    echo "<td>".$no++."</td>";
                    echo "<td>".$row['name']."</td>";
                    echo "<td>".$row['deskripsi']."</td>";
                    echo "<td>Rp ".number_format($row['harga'],0,',','.')."</td>";
                    echo "<td>".$row['kategori']."</td>";
                    echo "<td><img src='uploads/".$row['image']."' width='80'></td>";
                    echo "<td>
                          <a href='edit_menu.php?id=".$row['id']."' class='edit-btn'>Edit</a>
                          <a href='javascript:void(0);' class='delete-btn' onclick='confirmDelete(\"hapus_menu.php?id=".$row['id']."\", \"".$row['name']."\")'>Hapus</a>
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
        <h3 id="modalText">Yakin ingin menghapus menu ini?</h3>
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
    document.getElementById("modalText").innerText = "Yakin ingin menghapus menu \"" + nama + "\"?";
}
function closeModal() {
    document.getElementById("deleteModal").style.display = "none";
}
</script>
</body>
</html>
