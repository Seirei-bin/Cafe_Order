<?php
include '../db.php'; // koneksi database

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $kategori = $_POST['kategori'];

    // Validasi kategori
    $validKategori = ['Makanan', 'Minuman'];
    if(!in_array($kategori, $validKategori)){
        die("Kategori tidak valid!");
    }

    // Upload gambar
    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];
    $folder = "uploads/" . basename($image);

    if(move_uploaded_file($tmp, $folder)){
        $sql = "INSERT INTO menu (name, deskripsi, harga, kategori, image) 
                VALUES ('$name','$deskripsi','$harga','$kategori','$image')";
        if($conn->query($sql)){
            header("Location: menu.php");
            exit;
        } else {
            echo "Gagal tambah menu: ".$conn->error;
        }
    } else {
        echo "Upload gambar gagal!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Tambah Menu</title>
<link rel="stylesheet" href="../assets/astyle.css">
</head>
<body>
<div class="main-content">
<h2>Tambah Menu</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Nama Menu" required><br><br>
    <textarea name="deskripsi" placeholder="Deskripsi Menu"></textarea><br><br>
    <input type="number" name="harga" placeholder="Harga" required><br><br>

    <!-- Dropdown kategori -->
    <select name="kategori" required>
        <option value="">--Pilih Kategori--</option>
        <option value="Makanan">Makanan</option>
        <option value="Minuman">Minuman</option>
    </select><br><br>

    <input type="file" name="image" required><br><br>
    <button type="submit" name="submit" class="add-btn">Tambah</button>
</form>
</div>
</body>
</html>
