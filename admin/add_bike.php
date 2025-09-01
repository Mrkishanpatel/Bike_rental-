<?php
include 'db_connect.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['bike_name'];
    $type = $_POST['bike_type'];
    $price = $_POST['price_per_hour'];

    $stmt = $conn->prepare("INSERT INTO bikes (bike_name, bike_type, price_per_hour) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $name, $type, $price);
    if ($stmt->execute()) {
        echo "<script>alert('Bike added successfully!'); window.location='bikes.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Bike</title>
    <link rel="stylesheet" href="css/addbike.css"> <!-- Link to CSS -->
</head>
<body>

<form method="post">
    <h2>Add New Bike</h2>
    <input type="text" name="bike_name" placeholder="Bike Name" required>
    <input type="text" name="bike_type" placeholder="Bike Type" required>
    <input type="number" name="price_per_hour" placeholder="Price Per Hour" required>
    <button type="submit">Add Bike</button>
</form>

</body>
</html>
