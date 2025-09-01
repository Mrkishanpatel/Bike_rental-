<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/adminn.css">
</head>
<body>

<div class="admin-container">
<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="brands.php">Manage Brands</a>
    <a href="bikes.php">Manage Bikes</a>
    <a href="bookings.php">Manage Bookings</a>
    <a href="report.php">sales</a>
    <a href="logout.php">Logout</a>
</div>


    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            Welcome, Admin!
        </div>

        <div class="table-container">
            <h3>Recent Bookings</h3>
            <table>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Bike</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>John Doe</td>
                    <td>Honda CBR</td>
                    <td>Pending</td>
                    <td><a href="#" class="btn btn-danger">Cancel</a></td>
                </tr>
            </table>
        </div>
    </div>
</div>

</body>
</html>
