<?php
// Include database connection
require '../db_connect.php';

// Get current month and year
$currentMonth = date('m');
$currentYear = date('Y');

// Prepare monthly sales data
$monthlyData = [];
$monthNames = [];
$monthlySales = [];

// Query to get monthly sales data
$sql = "SELECT 
            MONTH(created_at) as month,
            MONTHNAME(created_at) as month_name,
            SUM(total_price) as total_sales
        FROM 
            bookings
        WHERE 
            status = 'Approved' AND
            YEAR(created_at) = $currentYear
        GROUP BY 
            MONTH(created_at),
            MONTHNAME(created_at)
        ORDER BY 
            MONTH(created_at) ASC";

$result = mysqli_query($conn, $sql);

// Check if we have results
if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $monthNames[] = $row['month_name'];
        $monthlySales[] = (float)$row['total_sales'];
        $monthlyData[] = [
            "month" => $row['month'],
            "month_name" => $row['month_name'],
            "total_sales" => (float)$row['total_sales']
        ];
    }
}

// Calculate some statistics
$totalSales = array_sum($monthlySales);
$averageMonthlySales = count($monthlySales) > 0 ? $totalSales / count($monthlySales) : 0;
$highestMonth = "";
$highestSales = 0;

foreach ($monthlyData as $data) {
    if ($data['total_sales'] > $highestSales) {
        $highestSales = $data['total_sales'];
        $highestMonth = $data['month_name'];
    }
}

// Get daily sales data for detailed view
$dailyDataPoints = [];
$dailySql = "SELECT 
                DATE(created_at) AS date, 
                SUM(total_price) AS total_sales
            FROM 
                bookings
            WHERE 
                status = 'Approved' AND
                MONTH(created_at) = $currentMonth AND
                YEAR(created_at) = $currentYear
            GROUP BY 
                DATE(created_at)
            ORDER BY 
                DATE(created_at) ASC";

$dailyResult = mysqli_query($conn, $dailySql);

if ($dailyResult && mysqli_num_rows($dailyResult) > 0) {
    while ($row = mysqli_fetch_assoc($dailyResult)) {
        $formattedDate = date("d M", strtotime($row['date']));
        $dailyDataPoints[] = [
            "label" => $formattedDate,
            "y" => (float)$row['total_sales']
        ];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sales Overview</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f7fa;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            font-size: 24px;
            text-align: center;
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .dashboard {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            padding: 20px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .stats-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            width: 100%;
            margin-bottom: 20px;
        }
        .stat-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
            flex: 1;
            min-width: 250px;
            margin-right: 20px;
        }
        .stat-card:last-child {
            margin-right: 0;
        }
        .stat-title {
            font-size: 16px;
            color: #7f8c8d;
            margin-bottom: 10px;
        }
        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
        }
        .chart-container {
            width: 100%;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .chart-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 20px;
            color: #2c3e50;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
        }
        .chart-wrapper {
            position: relative;
            height: 350px;
        }
        @media (max-width: 768px) {
            .stats-container {
                flex-direction: column;
            }
            .stat-card {
                margin-right: 0;
                width: 100%;
            }
            .chart-wrapper {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="header">Sales Dashboard</div>
    
    <div class="dashboard">
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-title">Total Sales (<?php echo date('Y'); ?>)</div>
                <div class="stat-value">₹<?php echo number_format($totalSales, 2); ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-title">Average Monthly Sales</div>
                <div class="stat-value">₹<?php echo number_format($averageMonthlySales, 2); ?></div>
            </div>
            
            <div class="stat-card">
                <div class="stat-title">Best Performing Month</div>
                <div class="stat-value"><?php echo $highestMonth ? $highestMonth : 'N/A'; ?></div>
            </div>
        </div>
        
        <div class="chart-container">
            <div class="chart-title">Monthly Sales Overview (<?php echo date('Y'); ?>)</div>
            <div class="chart-wrapper">
                <canvas id="monthlySalesChart"></canvas>
            </div>
        </div>
        
        <div class="chart-container">
            <div class="chart-title">Daily Sales (<?php echo date('F Y'); ?>)</div>
            <div class="chart-wrapper">
                <canvas id="dailySalesChart"></canvas>
            </div>
        </div>
    </div>
    
    <script>
        // Monthly sales chart
        const monthlyCtx = document.getElementById('monthlySalesChart').getContext('2d');
        const monthlySalesChart = new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: <?= json_encode($monthNames) ?>,
                datasets: [{
                    label: 'Monthly Sales (₹)',
                    data: <?= json_encode($monthlySales) ?>,
                    backgroundColor: 'rgba(52, 152, 219, 0.7)',
                    borderColor: 'rgba(52, 152, 219, 1)',
                    borderWidth: 1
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
                                return '₹' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        },
                        title: {
                            display: true,
                            text: 'Amount (₹)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Month'
                        }
                    }
                }
            }
        });
        
        // Daily sales chart
        const dailyCtx = document.getElementById('dailySalesChart').getContext('2d');
        const dailySalesChart = new Chart(dailyCtx, {
            type: 'line',
            data: {
                labels: <?= json_encode(array_column($dailyDataPoints, 'label')) ?>,
                datasets: [{
                    label: 'Daily Sales (₹)',
                    data: <?= json_encode(array_column($dailyDataPoints, 'y')) ?>,
                    fill: false,
                    backgroundColor: 'rgba(46, 204, 113, 0.7)',
                    borderColor: 'rgba(46, 204, 113, 1)',
                    borderWidth: 2,
                    tension: 0.1,
                    pointBackgroundColor: 'rgba(46, 204, 113, 1)',
                    pointRadius: 4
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
                                return '₹' + context.parsed.y.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '₹' + value.toLocaleString();
                            }
                        },
                        title: {
                            display: true,
                            text: 'Amount (₹)'
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Date'
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>