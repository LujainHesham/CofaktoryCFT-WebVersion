<!DOCTYPE html>
<html>
<head>
    <title>CIO Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        
        body {
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        
        .header {
            background-color: #2e7d32;
            color: white;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .header-logo {
            display: flex;
            align-items: center;
        }
        
        .header-title {
            margin-left: 15px;
        }
        
        .header-title h1 {
            margin: 0;
            font-size: 18px;
        }
        
        .header-title h2 {
            margin: 5px 0 0;
            font-size: 16px;
            font-weight: normal;
        }
        
        .user-info {
            text-align: right;
            margin-right: 15px;
        }
        
        .logout-btn {
            background-color: #d32f2f;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 15px;
        }
        
        .tabs {
            display: flex;
            background-color: #fff;
            border-radius: 4px 4px 0 0;
            overflow: hidden;
            border: 1px solid #ddd;
            border-bottom: none;
        }
        
        .tabs button {
            background-color: #f9f9f9;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 12px 20px;
            font-size: 16px;
            flex-grow: 1;
            border-right: 1px solid #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .tabs button:last-child {
            border-right: none;
        }
        
        .tabs button i {
            margin-right: 8px;
        }
        
        .tabs button.active {
            background-color: #4CAF50;
            color: white;
        }
        
        .tab-content {
            display: none;
            background-color: white;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 0 0 4px 4px;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .alert {
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
        
        .alert-error {
            background: #fdd;
            border: 1px solid #f00;
        }
        
        .alert-success {
            background: #dfd;
            border: 1px solid #0f0;
        }
        
        .form-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-gap: 10px;
            margin-bottom: 15px;
        }
        
        .form-row {
            display: flex;
            align-items: center;
        }
        
        .form-row label {
            min-width: 120px;
        }
        
        input, select, button, textarea {
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: 100%;
        }
        
        button {
            cursor: pointer;
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px 15px;
            margin-right: 5px;
        }
        
        button.delete-btn {
            background-color: #f44336;
        }
        
        button.reset-btn {
            background-color: #ff9800;
        }
        
        button.refresh-btn {
            background-color: #2196F3;
        }
        
        .action-buttons {
            display: flex;
            margin-bottom: 15px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        table, th, td {
            border: 1px solid #ddd;
        }
        
        th, td {
            text-align: left;
            padding: 12px;
        }
        
        th {
            background-color: #f2f2f2;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: #f1f1f1;
        }
        
        /* Add styling for city tabs */
        .city-tabs {
            display: flex;
            background-color: #f9f9f9;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid #ddd;
            margin-bottom: 15px;
        }
        
        .city-tabs button {
            background-color: #f9f9f9;
            border: none;
            outline: none;
            cursor: pointer;
            padding: 8px 16px;
            font-size: 14px;
            border-right: 1px solid #ddd;
        }
        
        .city-tabs button:last-child {
            border-right: none;
        }
        
        .city-tabs button.active {
            background-color: #4CAF50;
            color: white;
        }
        
        /* Summary cards styling */
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        
        .summary-card {
            background-color: #4CAF50;
            color: white;
            padding: 15px;
            border-radius: 4px;
            width: 24%;
            text-align: center;
        }
        
        .summary-card h4 {
            margin: 0;
            font-size: 16px;
        }
        
        .summary-card p {
            font-size: 24px;
            font-weight: bold;
            margin: 10px 0 0;
        }
        
        .summary-card.total {
            background-color: #333;
        }
        
        /* Status styling */
        .status-select {
            padding: 5px;
            border-radius: 3px;
            width: 100%;
        }
        
        /* Make rows look clickable */
        .clickable-row {
            cursor: pointer;
        }
        
        .clickable-row:hover {
            background-color: #f5f5f5;
        }
        
        /* Selected row styling */
        .selected-row {
            background-color: #e6f7ff !important;
            border-left: 4px solid #1890ff;
        }
        
        /* Additional styles for the reduction plans tab */
        .plan-row {
            cursor: pointer;
        }
        
        .plan-row:hover {
            background-color: #f5f5f5;
        }
        
        .save-btn, .pdf-btn {
            padding: 8px 15px;
            margin-left: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        
        .save-btn {
            background-color: #4CAF50;
            color: white;
        }
        
        .pdf-btn {
            background-color: #f44336;
            color: white;
        }
        
        .pdf-btn:disabled {
            background-color: #cccccc;
            cursor: not-allowed;
        }
    </style>
    <script>
        // Define APP_URL for use in JavaScript
        const APP_URL = "<?= APP_URL ?>";
        
        // Move JavaScript functions to head
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
                tab.style.display = 'none';
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            document.getElementById(tabName).style.display = 'block';
            
            // Update active tab button
            document.querySelectorAll('.tabs button').forEach(button => {
                button.classList.remove('active');
            });
            
            // Find the button that was clicked and add active class
            document.querySelectorAll('.tabs button').forEach(button => {
                if (button.innerHTML.toLowerCase().includes(tabName.toLowerCase())) {
                    button.classList.add('active');
                }
            });
        }
        
        function showCityTab(cityName) {
            // Hide all city contents
            document.querySelectorAll('.city-content').forEach(content => {
                content.style.display = 'none';
            });
            
            // Show selected city content
            document.getElementById(cityName + '-content').style.display = 'block';
            
            // Update active city tab button
            document.querySelectorAll('.city-tabs button').forEach(button => {
                button.classList.remove('active');
            });
            
            // Find the button that was clicked and add active class
            document.querySelectorAll('.city-tabs button').forEach(button => {
                if (button.innerHTML.toLowerCase().includes(cityName.toLowerCase())) {
                    button.classList.add('active');
                }
            });
        }
        
        // Initialize when DOM is loaded
        document.addEventListener('DOMContentLoaded', function() {
            // Add event listeners to tab buttons
            document.querySelectorAll('.tabs button').forEach((button, index) => {
                button.addEventListener('click', function() {
                    const tabName = index === 0 ? 'overview' : 'reduction';
                    showTab(tabName);
                });
            });
            
            // Add event listeners to city tab buttons
            document.querySelectorAll('.city-tabs button').forEach(button => {
                button.addEventListener('click', function() {
                    const cityName = this.textContent.trim().toLowerCase();
                    showCityTab(cityName);
                });
            });
            
            // Add event listeners to plan rows for selection
            let selectedPlanId = null;
            const generatePdfBtn = document.getElementById('generatePdfBtn');
            
            // Check if plan rows exist
            const planRows = document.querySelectorAll('.plan-row');
            console.log('Found ' + planRows.length + ' plan rows');
            
            planRows.forEach(row => {
                // Debug attribute
                const planId = row.getAttribute('data-plan-id');
                console.log('Row with plan ID: ' + planId);
                
                row.addEventListener('click', function() {
                    // Remove selected class from all rows
                    document.querySelectorAll('.plan-row').forEach(r => {
                        r.classList.remove('selected-row');
                    });
                    
                    // Add selected class to clicked row
                    this.classList.add('selected-row');
                    
                    // Store the selected plan ID
                    selectedPlanId = this.getAttribute('data-plan-id');
                    console.log('Selected Plan ID:', selectedPlanId);
                    
                    // Enable the generate PDF button
                    generatePdfBtn.disabled = false;
                });
            });
            
            // Add event listener to generate PDF button
            generatePdfBtn.addEventListener('click', function() {
                if (selectedPlanId) {
                    alert('Opening PDF for Plan ID: ' + selectedPlanId);
                    window.open(`${APP_URL}/?controller=cio&action=generate_reduction_plan_report&plan_id=${selectedPlanId}`, '_blank');
                } else {
                    alert('No plan selected. Please click on a plan first.');
                }
            });
            
            // Initial tab setup
            showTab('overview');
            
            // Set first city as active if exists
            const firstCityTab = document.querySelector('.city-tabs button');
            if (firstCityTab) {
                const firstCity = firstCityTab.textContent.trim().toLowerCase();
                showCityTab(firstCity);
            }
        });
    </script>
</head>
<body>
    <!-- Header Section -->
    <div class="header">
        <div class="header-logo">
            <i class="fas fa-leaf fa-2x"></i>
            <div class="header-title">
                <h1>Coffee Factory Carbon Tracker</h1>
                <h2>Chief Information Officer Dashboard</h2>
            </div>
        </div>
        <div class="user-info">
            <p><?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'User' ?></p>
            <p>Role: CIO</p>
        </div>
        <a href="<?= APP_URL ?>/?controller=auth&action=logout">
            <button class="logout-btn">Log Out</button>
        </a>
    </div>

    <div class="container">
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error"><?= $_SESSION['error'] ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success"><?= $_SESSION['success'] ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        
        <div class="tabs">
            <button class="active"><i class="fas fa-globe-americas"></i> Overview</button>
            <button><i class="fas fa-leaf"></i> Reduction Plans</button>
        </div>

                <!-- Overview Tab -->
        <div id="overview" class="tab-content active">
            <h2>Carbon Emissions Overview</h2>
            
                    <!-- City Tabs -->
            <div class="city-tabs">
                            <?php foreach (array_keys($cityMap) as $index => $city): ?>
                    <button class="<?= $index === 0 ? 'active' : '' ?>">
                                        <?= $city ?>
                                    </button>
                            <?php endforeach; ?>
            </div>
                        
            <!-- City Tab Contents -->
                            <?php foreach (array_keys($cityMap) as $index => $city): ?>
                                <?php 
                                $cityData = $emissionData[$city] ?? [];
                                $totalProduction = array_sum(array_column($cityData, 'production'));
                                $totalPackaging = array_sum(array_column($cityData, 'packaging'));
                                $totalDistribution = array_sum(array_column($cityData, 'distribution'));
                                $totalEmissions = array_sum(array_column($cityData, 'total'));
                                ?>
                <div id="<?= strtolower($city) ?>-content" class="city-content" style="<?= $index === 0 ? '' : 'display: none;' ?>">
                                    <!-- Summary Cards -->
                    <div class="summary-row">
                                            <div class="summary-card">
                            <h4><i class="fas fa-industry"></i> Production</h4>
                                                <p><?= number_format($totalProduction, 2) ?> kg</p>
                                            </div>
                                            <div class="summary-card">
                            <h4><i class="fas fa-box"></i> Packaging</h4>
                                                <p><?= number_format($totalPackaging, 2) ?> kg</p>
                                            </div>
                                            <div class="summary-card">
                            <h4><i class="fas fa-truck"></i> Distribution</h4>
                                                <p><?= number_format($totalDistribution, 2) ?> kg</p>
                                            </div>
                        <div class="summary-card total">
                            <h4><i class="fas fa-globe"></i> Total Emissions</h4>
                                                <p><?= number_format($totalEmissions, 2) ?> kg</p>
                                        </div>
                                    </div>
                                    
                                    <!-- Data Table -->
                    <table>
                                                <tr>
                                                    <th>Branch ID</th>
                                                    <th>Branch Name</th>
                                                    <th>Production (kg)</th>
                                                    <th>Packaging (kg)</th>
                                                    <th>Distribution (kg)</th>
                                                    <th>Total (kg)</th>
                                                </tr>
                                                <?php if (!empty($cityData)): ?>
                                                    <?php foreach ($cityData as $row): ?>
                                                        <tr>
                                                            <td><?= $row['branch_id'] ?></td>
                                                            <td><?= $row['branch_name'] ?></td>
                                                            <td><?= number_format($row['production'], 2) ?></td>
                                                            <td><?= number_format($row['packaging'], 2) ?></td>
                                                            <td><?= number_format($row['distribution'], 2) ?></td>
                                    <td><strong><?= number_format($row['total'], 2) ?></strong></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                <?php else: ?>
                                                    <tr>
                                <td colspan="6" style="text-align: center;">No data available for <?= $city ?></td>
                                                    </tr>
                                                <?php endif; ?>
                                        </table>
                                    
                                    <!-- Actions -->
                    <div style="margin-top: 15px; text-align: right;">
                        <p style="float: left; font-weight: bold;">Total Emissions: <?= number_format($totalEmissions, 2) ?> kg</p>
                        <a href="<?= APP_URL ?>/?controller=cio&action=generate_<?= strtolower($city) ?>_report" target="_blank">
                            <button type="button"><i class="fas fa-file-pdf"></i> Generate <?= $city ?> PDF Report</button>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                </div>

                <!-- Reduction Plans Tab -->
        <div id="reduction" class="tab-content">
            <h2>Carbon Reduction Plans</h2>
            
                        <form method="POST" action="<?= APP_URL ?>/?controller=cio&action=saveStatus">
                <table>
                                        <tr>
                                            <th>Plan ID</th>
                                            <th>Branch ID</th>
                                            <th>Strategy</th>
                                            <th>Implementation Costs</th>
                                            <th>Projected Profits</th>
                                            <th>ROI</th>
                                            <th>Status</th>
                                        </tr>
                                        <?php if (!empty($reductionPlans)): ?>
                                            <?php foreach ($reductionPlans as $plan): ?>
                                                <?php 
                                $costs = $plan->getImplementationCosts();
                                $profits = $plan->getProjectedAnnualProfits();
                                $roi = ($costs > 0) ? (($profits - $costs) / $costs) * 100 : 0;
                                $planId = $plan->getReductionId();
                            ?>
                            <tr class="plan-row" data-plan-id="<?= $planId ?>">
                                <td><?= $planId ?></td>
                                <td><?= $plan->getBranchId() ?></td>
                                <td><?= $plan->getStrategy() ?></td>
                                                    <td>$<?= number_format($costs, 2) ?></td>
                                                    <td>$<?= number_format($profits, 2) ?></td>
                                                    <td><?= number_format($roi, 1) ?>%</td>
                                                    <td>
                                    <select name="status[<?= $planId ?>]" class="status-select">
                                                            <?php foreach ($statusMap as $id => $name): ?>
                                            <option value="<?= $id ?>" <?= $plan->getStatusId() == $id ? 'selected' : '' ?>>
                                                                    <?= $name ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                            <td colspan="7" style="text-align: center;">No reduction plans available</td>
                                            </tr>
                                        <?php endif; ?>
                                </table>
                
                <div style="margin-top: 15px; text-align: right;">
                    <button type="submit" class="save-btn"><i class="fas fa-save"></i> Save Status Changes</button>
                    <button type="button" id="generatePdfBtn" class="pdf-btn" disabled><i class="fas fa-file-pdf"></i> Generate Selected Plan PDF</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>