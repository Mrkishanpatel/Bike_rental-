<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("UPDATE bookings SET status = 'Cancelled' WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Booking Cancelled Successfully'); window.location.href='bookings.php';</script>";
    } else {
        echo "<script>alert('Error Cancelling Booking'); window.location.href='bookings.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Invalid Booking ID'); window.location.href='bookings.php';</script>";
}

$conn->close();
?>
