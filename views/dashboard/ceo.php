<?php
// ceo_dashboard_view.php
?>
<!DOCTYPE html>
<html>
<head>
    <title>CEO Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            width: 800px;
            height: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ddd;
        }
        .chart-title {
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <h1>CEO Dashboard</h1>
    
    <?php if (isset($data['error'])): ?>
        <div class="error"><?= $data['error'] ?></div>
    <?php else: ?>
        
        <!-- Emissions Over Time -->
        <div class="chart-container">
            <h3 class="chart-title">Emissions Over Time</h3>
            <canvas id="emissionsOverTimeChart"></canvas>
        </div>

        <!-- Emissions by City -->
        <div class="chart-container">
            <h3 class="chart-title">Emissions by City</h3>
            <canvas id="emissionsByCityChart"></canvas>
        </div>

        <script>
            // Emissions Over Time Chart
            new Chart(document.getElementById('emissionsOverTimeChart'), {
                type: 'line',
                data: {
                    labels: <?= json_encode($data['emissionsOverTime']['labels']) ?>,
                    datasets: [{
                        label: 'Total Emissions',
                        data: <?= json_encode($data['emissionsOverTime']['data']) ?>,
                        borderColor: 'rgb(255, 99, 132)',
                        tension: 0.1
                    }]
                }
            });

            // Emissions by City Chart
            new Chart(document.getElementById('emissionsByCityChart'), {
                type: 'bar',
                data: {
                    labels: <?= json_encode(array_keys($data['emissionsByCity'])) ?>,
                    datasets: [{
                        label: 'Emissions',
                        data: <?= json_encode(array_values($data['emissionsByCity'])) ?>,
                        backgroundColor: 'rgba(54, 162, 235, 0.2)',
                        borderColor: 'rgb(54, 162, 235)',
                        borderWidth: 1
                    }]
                }
            });

            // Additional chart initializations...
        </script>

    <?php endif; ?>

    <a href="<?= APP_URL ?>/?controller=auth&action=logout">Logout</a>
</body>
</html>