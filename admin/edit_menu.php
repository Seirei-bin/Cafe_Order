<?php
include '../db.php'; // satu folder di atas

$id = $_GET['id'];
$sql = "SELECT * FROM menu WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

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

    // Cek upload gambar baru
    if($_FILES['image']['name']){
        $image = $_FILES['image']['name'];
        $tmp = $_FILES['image']['tmp_name'];
        move_uploaded_file($tmp, "uploads/".$image);
        $sql = "UPDATE menu SET name='$name', deskripsi='$deskripsi', harga='$harga', kategori='$kategori', image='$image' WHERE id=$id";
    } else {
        $sql = "UPDATE menu SET name='$name', deskripsi='$deskripsi', harga='$harga', kategori='$kategori' WHERE id=$id";
    }

    if($conn->query($sql)){
        header("Location: menu.php");
    } else {
        echo "Gagal update menu: ".$conn->error;
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Menu</title>
    <link rel="stylesheet" href="../assets/astyle.css">
</head>
<body>
<div class="main-content">
<h2>Edit Menu</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" value="<?= $row['name'] ?>" required><br><br>
    <textarea name="deskripsi"><?= $row['deskripsi'] ?></textarea><br><br>
    <input type="number" name="harga" value="<?= $row['harga'] ?>" required><br><br>
    <select name="kategori" required>
    <option value="">--Pilih Kategori--</option>
    <option value="Makanan" <?= $row['kategori']=='Makanan'?'selected':'' ?>>Makanan</option>
    <option value="Minuman" <?= $row['kategori']=='Minuman'?'selected':'' ?>>Minuman</option>
</select><br><br>

    <input type="file" name="image"><br>
    <small>Biarkan kosong jika tidak ingin ganti gambar</small><br><br>
    <button type="submit" name="submit" class="edit-btn">Update</button>
</form>
</div>
  
</body>
</html>
