<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $brand_name = $_POST['brand_name'];
    $conn->query("INSERT INTO brands (brand_name) VALUES ('$brand_name')");
    header("Location: manage-brands.php");
    exit();
}

$result = $conn->query("SELECT * FROM brands");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Brands</title>
    <link rel="stylesheet" href="css/adminn.css">
</head>
<body>
<div class="admin-container">
    <div class="sidebar">
        <a href="dashboard.php">Dashboard</a>
        <a href="brands.php">Manage Brands</a>
        <a href="bikes.php">Manage Bikes</a>
        <a href="bookings.php">Manage Bookings</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main-content">
        <h2>Manage Brands</h2>
        <div class="form-container">
            <form method="post">
                <input type="text" name="brand_name" placeholder="Brand Name" required>
                <button type="submit">Add Brand</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Brand Name</th>
                    <th>Action</th>
                </tr>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['brand_name']; ?></td>  <!-- FIXED -->
                    <td>
                        <a href="delete-brand.php?id=<?= $row['id']; ?>" class="btn btn-danger">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>
</body>
</html>
