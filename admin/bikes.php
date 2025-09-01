<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM bikes");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Bikes</title>
    <link rel="stylesheet" href="css/adminn.css">

</head>
<body>
    <h2>Bikes</h2>
    <a href="add_bike.php">Add New Bike</a>
    <table border="1">
        <tr>
            <th>ID</th><th>Name</th><th>Type</th><th>Price</th><th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['bike_name'] ?></td>
            <td><?= $row['bike_type'] ?></td>
            <td><?= $row['price_per_hour'] ?></td>
            <td>
                <a href="delete_bike.php?id=<?= $row['id'] ?>">Delete</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
