<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: index.php");
    exit();
}

// Fetch booking details from the database
$result = $conn->query("
    SELECT 
        b.id, 
        b.name AS user_name, 
        b.phone, 
        bk.bike_name, 
        b.start_time, 
        b.end_time, 
        b.status, 
        b.address
    FROM bookings b
    JOIN bikes bk ON b.bike_id = bk.id
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="css/adminn.css">
</head>
<body>
    <h2>Manage Bookings</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>User</th>
            <th>Phone</th>
            <th>Bike</th>
            <th>Start Time</th>
            <th>End Time</th>
            <th>Status</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['user_name'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['bike_name'] ?></td>
            <td><?= $row['start_time'] ?></td>
            <td><?= $row['end_time'] ?></td>
            <td><?= ucfirst($row['status']) ?></td>
            <td><?= $row['address'] ?></td>
            <td>
                <a href="approve_booking.php?id=<?= $row['id'] ?>">Approve</a> | 
                <a href="cancel_booking.php?id=<?= $row['id'] ?>">Cancel</a>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
