<?php
include 'db_connect.php';
// Total Bookings
$totalBookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM bookings"))['total'];
// Total Users (unique emails)
$totalUsers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT email) AS users FROM bookings"))['users'];
// Total Sales from Bookings
$totalSales = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(total_price) AS total FROM bookings WHERE is_verified = 1"))['total'];
// Total Revenue from Payments Table
$totalPayments = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) AS total FROM payments"))['total'];

// Daily Bookings Data (last 30 days)
$dailyBookingsData = mysqli_query($conn, "
    SELECT DATE(created_at) AS booking_date, COUNT(*) AS booking_count
    FROM bookings
    WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
    GROUP BY booking_date
    ORDER BY booking_date ASC
");
$bookingDates = [];
$bookingCounts = [];
while ($row = mysqli_fetch_assoc($dailyBookingsData)) {
    $bookingDates[] = $row['booking_date'];
    $bookingCounts[] = (int)$row['booking_count']; // Cast to int to ensure numeric values
}

// Simple donut chart for comparison
$totalMetrics = [
    'Total Sales' => $totalSales,
    'Total Users' => $totalUsers,
    'Total Bookings' => $totalBookings
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bike Rental Reports</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            padding: 20px;
        }
        h1 {
            color: #333;
        }
        .report-card {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .report-title {
            font-size: 24px;
            margin-bottom: 10px;
            color: #444;
        }
        .report-value {
            font-size: 36px;
            color: #1e88e5;
        }
        .chart-container {
            position: relative;
            height: 400px;
            width: 100%;
            margin: 20px 0;
        }
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 20px;
        }
        @media (max-width: 768px) {
            .metrics-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <h1>📊 Bike Rental System Report Dashboard</h1>
    <div class="report-card">
        <div class="report-title">Total Bookings</div>
        <div class="report-value"><?php echo $totalBookings; ?></div>
    </div>
    <div class="report-card">
        <div class="report-title">Total Registered Users</div>
        <div class="report-value"><?php echo $totalUsers; ?></div>
    </div>

    <div class="report-card">
        <div class="report-title">Total Revenue </div>
        <div class="report-value">₹<?php echo number_format($totalPayments, 2); ?></div>
    </div>
    
    <div class="metrics-grid">
        <!-- Daily Bookings Chart -->
        <div class="report-card">
            <div class="report-title">Monthly Bookings Chart</div>
            <div class="chart-container">
                <canvas id="bookingsChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Business Metrics Overview -->
    <div class="report-card">
        <div class="report-title">Business Metrics Overview</div>
        <div class="chart-container">
            <canvas id="metricsChart"></canvas>
        </div>
    </div>
    
    <script>
        // Format dates for display
        const formatDates = dates => {
            return dates.map(date => {
                const d = new Date(date);
                return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
            });
        };
        
        // Daily Bookings Chart - Narrower bars with spacing
        const bookingsData = <?php echo json_encode(array_map('intval', $bookingCounts)); ?>;
        const bookingDates = formatDates(<?php echo json_encode($bookingDates); ?>);
        
        const bookingsCtx = document.getElementById('bookingsChart').getContext('2d');
        const bookingsChart = new Chart(bookingsCtx, {
            type: 'bar',
            data: {
                labels: bookingDates,
                datasets: [
                    {
                        type: 'bar',
                        label: 'Daily Bookings',
                        data: bookingsData,
                        backgroundColor: '#2185d0',
                        // These two properties control the width and spacing of bars
                        barPercentage: 0.1,  // Controls the width of the bar relative to the category width
                        categoryPercentage: 0.8,  // Controls the width of the category relative to the x-axis
                        borderWidth: 0,
                        borderRadius: 3,
                        order: 2
                    },
                    {
                        type: 'line',
                        label: 'Trend',
                        data: bookingsData,
                        borderColor: '#000000',
                        borderWidth: 2,
                        pointBackgroundColor: '#000000',
                        pointRadius: 4,
                        tension: 0.4,
                        fill: false,
                        order: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            display: true,
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        ticks: {
                            precision: 0,
                            color: '#666'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#666',
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                },
                plugins: {
                    legend: { 
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            title: function(tooltipItems) {
                                const date = new Date(tooltipItems[0].label);
                                return date.toLocaleDateString('en-US', {
                                    year: 'numeric',
                                    month: 'short',
                                    day: 'numeric'
                                });
                            },
                            label: function(context) {
                                if (context.dataset.label === 'Daily Bookings') {
                                    return `Bookings: ${context.raw}`;
                                } else {
                                    return `Trend: ${context.raw}`;
                                }
                            }
                        },
                        backgroundColor: 'rgba(0, 0, 0, 0.7)',
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        padding: 10,
                        displayColors: false
                    }
                }
            }
        });
        
        // Business Metrics Overview Chart (Doughnut)
        const metricsCtx = document.getElementById('metricsChart').getContext('2d');
        const metricsChart = new Chart(metricsCtx, {
            type: 'doughnut',
            data: {
                labels: ['Total Sales (₹)', 'Users', 'Bookings'],
                datasets: [{
                    data: [
                        <?php echo $totalSales; ?>, 
                        <?php echo $totalUsers; ?>, 
                        <?php echo $totalBookings; ?>
                    ],
                    backgroundColor: [
                        '#1e88e5',  // Blue for sales
                        '#43a047',  // Green for users
                        '#fb8c00'   // Orange for bookings
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                if (label) {
                                    const value = context.raw;
                                    if (label.includes('Sales')) {
                                        return label + ': ₹' + value.toLocaleString();
                                    } else {
                                        return label + ': ' + value.toLocaleString();
                                    }
                                }
                                return null;
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>