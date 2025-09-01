<?php
include 'db_connect.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Check if ID is provided
if (isset($_GET['id'])) {
    $bike_id = $_GET['id'];

    // Prepare the SQL DELETE statement
    $stmt = $conn->prepare("DELETE FROM bikes WHERE id = ?");
    $stmt->bind_param("i", $bike_id);

    if ($stmt->execute()) {
        echo "<script>alert('Bike deleted successfully!'); window.location='bikes.php';</script>";
    } else {
        echo "<script>alert('Error deleting bike!'); window.location='bikes.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Invalid request!'); window.location='bikes.php';</script>";
}

$conn->close();
?>
