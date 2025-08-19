<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

include '../db.php';

// Hitung total pesanan
$sql_orders = "SELECT COUNT(*) AS total_orders FROM orders";
$res_orders = $conn->query($sql_orders);
$total_orders = ($res_orders->num_rows > 0) ? $res_orders->fetch_assoc()['total_orders'] : 0;

// Hitung total menu
$sql_menu = "SELECT COUNT(*) AS total_menu FROM menu";
$res_menu = $conn->query($sql_menu);
$total_menu = ($res_menu->num_rows > 0) ? $res_menu->fetch_assoc()['total_menu'] : 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../assets/astyle.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <h2>Admin Étoile</h2>
            <ul>
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="menu.php">Kelola Menu</a></li>
                <li><a href="orders.php">Kelola Pesanan</a></li>
                <li><a href="../logout.php">Logout</a></li>
            </ul>
        </aside>
        <main class="main-content">
            <header>
                <h1>Dashboard Admin</h1>
            </header>
            <section class="cards">
                <div class="card">
                    <h3>Total Pesanan</h3>
                    <p><?php echo $total_orders; ?></p>
                </div>
                <div class="card">
                    <h3>Menu Tersedia</h3>
                    <p><?php echo $total_menu; ?></p>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
