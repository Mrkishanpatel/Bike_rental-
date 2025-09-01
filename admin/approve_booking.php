<?php
include 'db_connect.php';
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Get booking ID from URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Update booking status to "Approved"
    $stmt = $conn->prepare("UPDATE bookings SET status = 'Approved' WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Booking Approved Successfully'); window.location.href='bookings.php';</script>";
    } else {
        echo "<script>alert('Error Approving Booking'); window.location.href='bookings.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Invalid Booking ID'); window.location.href='bookings.php';</script>";
}

$conn->close();
?>
