<!DOCTYPE html>
<html>
<head>
    <title>OP Manager Dashboard</title>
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
        
        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        
        /* Add some styling for selected rows */
        .selected-row {
            background-color: #e6f7ff !important;
            border-left: 4px solid #1890ff;
        }
        
        /* Make rows look clickable */
        .user-row, .branch-row {
            cursor: pointer;
        }
        
        .user-row:hover, .branch-row:hover {
            background-color: #f5f5f5;
        }
        
        /* Style for the clear button */
        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }
    </style>
</head>
<body>
    <!-- Header Section -->
    <div class="header">
        <div class="header-logo">
            <img src="../assets/images/coffee_eco_logo.svg" alt="Logo" width="50" height="50">
            <div class="header-title">
                <h1>Coffee Factory Carbon Tracker</h1>
                <h2>Operational Manager Dashboard</h2>
            </div>
        </div>
        <div class="user-info">
            <p><?= isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'User' ?></p>
            <p><?= isset($_SESSION['branch_id']) ? 'Branch ID: ' . htmlspecialchars($_SESSION['branch_id']) : '' ?></p>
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
            <button class="active" onclick="showTab('users')"><i class="fas fa-users"></i> Users</button>
            <button onclick="showTab('branches')"><i class="fas fa-building"></i> Branches</button>
            <button onclick="showTab('production')"><i class="fas fa-industry"></i> Production</button>
            <button onclick="showTab('packaging')"><i class="fas fa-box"></i> Packaging</button>
            <button onclick="showTab('distribution')"><i class="fas fa-truck"></i> Distribution</button>
            <button onclick="showTab('report')"><i class="fas fa-chart-bar"></i> Report</button>
    </div>

    <!-- Users Tab -->
    <div id="users" class="tab-content active">
        <h2>User Management</h2>
        <form id="userForm" method="POST">
            <input type="hidden" id="editUserId" name="user_id" value="">
            <div class="form-grid">
                <div class="form-row">
                    <label for="userName">User Name:</label>
                    <input type="text" id="userName" name="name" required>
                </div>
                <div class="form-row">
                    <label for="userRole">Role:</label>
                    <select id="userRole" name="role" required>
                    <option value="BranchUser">Branch User</option>
                    <option value="OPManager">OP Manager</option>
                        <option value="CIO">CIO</option>
                        <option value="CEO">CEO</option>
                    </select>
                </div>
                <div class="form-row">
                    <label for="userEmail">Email:</label>
                    <input type="email" id="userEmail" name="email" required>
                </div>
                <div class="form-row">
                    <label for="userPassword">Password:</label>
                    <input type="password" id="userPassword" name="password" required>
                </div>
                <div class="form-row">
                    <label for="userBranch">Branch:</label>
                    <select id="userBranch" name="branch_id">
                        <option value="">Select Branch</option>
                        <?php foreach ($data['branches'] ?? [] as $branch): ?>
                            <option value="<?= $branch->getBranchId() ?>"><?= htmlspecialchars($branch->getLocation()) ?></option>
                        <?php endforeach; ?>
                </select>
                </div>
                <div class="form-row">
                    <label for="forcePasswordChange">Force Password Change:</label>
                    <input type="checkbox" id="forcePasswordChange" name="force_password_change" style="width: auto;">
                </div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" name="action" value="add_user" id="addUserBtn">Add</button>
                <button type="submit" name="action" value="delete_user" class="delete-btn" id="deleteUserBtn">Delete</button>
                <button type="submit" name="action" value="save_user" id="saveUserBtn">Save</button>
                <button type="submit" name="action" value="reset_password" class="reset-btn" id="resetPasswordBtn">Reset Password</button>
                <button type="submit" name="action" value="refresh_user" class="refresh-btn">Refresh</button>
                <button type="button" id="clearUserForm" class="btn-secondary">Clear Form</button>
            </div>
        </form>

        <table id="usersTable">
            <tr>
                    <th>User ID</th>
                <th>Name</th>
                <th>Role</th>
                <th>Email</th>
                    <th>Branch ID</th>
                    <th>Force Password Change</th>
                <th>Actions</th>
            </tr>
                <?php foreach ($data['users'] ?? [] as $user):
                    // Ensure $user is an object
                    if (!is_object($user)) {
                        // Potentially log an error or skip this iteration
                        continue;
                    }
                ?>
            <tr class="user-row" data-user-id="<?= $user->userID ?>" data-user-name="<?= htmlspecialchars($user->userName) ?>" 
                data-user-role="<?= htmlspecialchars($user->userRole) ?>" data-user-email="<?= htmlspecialchars($user->userEmail) ?>" 
                data-branch-id="<?= $user->branchID ?? '' ?>" data-force-password-change="<?= $user->forcePasswordChange ? '1' : '0' ?>">
                    <td><?= htmlspecialchars($user->userID) ?></td>
                <td><?= htmlspecialchars($user->userName) ?></td>
                <td><?= htmlspecialchars($user->userRole) ?></td>
                <td><?= htmlspecialchars($user->userEmail) ?></td>
                    <td><?= htmlspecialchars($user->branchID ?? 'N/A') ?></td>
                    <td><?= $user->forcePasswordChange ? 'Yes' : 'No' ?></td>
                <td>
                        <form method="POST" style="display: inline;">
                        <input type="hidden" name="user_id" value="<?= $user->userID ?>">
                            <button type="submit" name="action" value="delete_user" class="delete-btn">Delete</button>
                            <button type="submit" name="action" value="reset_password" class="reset-btn">Reset Password</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- Branches Tab -->
    <div id="branches" class="tab-content">
            <h2>Branch Management</h2>
        <form id="branchForm" method="POST">
            <input type="hidden" id="editBranchId" name="branch_id" value="">
            <div class="form-grid">
                <div class="form-row">
                    <label for="cityId">City:</label>
                    <select id="cityId" name="city_id" required>
                        <option value="">Select City</option>
                        <?php foreach ($data['cities'] ?? [] as $city): ?>
                            <option value="<?= $city->getCityId() ?>"><?= htmlspecialchars($city->getCityName()) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label for="branchLocation">Location:</label>
                    <input type="text" id="branchLocation" name="location" required>
                </div>
                <div class="form-row">
                    <label for="numEmployees">Num Employees:</label>
                    <input type="number" id="numEmployees" name="num_employees" required>
                </div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" name="action" value="add_branch" id="addBranchBtn">Add</button>
                <button type="submit" name="action" value="delete_branch" class="delete-btn" id="deleteBranchBtn">Delete</button>
                <button type="submit" name="action" value="save_branch" id="saveBranchBtn">Save</button>
                <button type="submit" name="action" value="refresh_branch" class="refresh-btn">Refresh</button>
                <button type="button" id="clearBranchForm" class="btn-secondary">Clear Form</button>
            </div>
        </form>

        <table id="branchesTable">
                <tr>
                    <th>Branch ID</th>
                    <th>City ID</th>
                    <th>Location</th>
                    <th>Num Employees</th>
                    <th>Actions</th>
                </tr>
                <?php foreach ($data['branches'] ?? [] as $branch): ?>
                <tr class="branch-row" data-branch-id="<?= $branch->getBranchId() ?>" 
                    data-city-id="<?= $branch->getCityId() ?>" 
                    data-location="<?= htmlspecialchars($branch->getLocation()) ?>" 
                    data-employees="<?= $branch->getNumberOfEmployees() ?>">
                    <td><?= htmlspecialchars($branch->getBranchId()) ?></td>
                    <td><?= htmlspecialchars($branch->getCityId()) ?></td>
                    <td><?= htmlspecialchars($branch->getLocation()) ?></td>
                    <td><?= htmlspecialchars($branch->getNumberOfEmployees()) ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="branch_id" value="<?= $branch->getBranchId() ?>">
                            <button type="submit" name="action" value="delete_branch" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Production Tab -->
        <div id="production" class="tab-content">
            <h2>Production Management</h2>
        <form id="productionForm" method="POST">
            <input type="hidden" id="editProductionId" name="production_id" value="">
            <div class="form-grid">
                <div class="form-row">
                    <label for="supplier">Supplier:</label>
                    <input type="text" id="supplier" name="supplier" required>
                </div>
                <div class="form-row">
                    <label for="coffeeType">Coffee Type:</label>
                    <select id="coffeeType" name="coffee_type" required>
                        <option value="">Select Coffee Type</option>
                        <option value="Arabica Beans">Arabica Beans</option>
                        <option value="Robusta Beans">Robusta Beans</option>
                        <option value="Organic Beans">Organic Beans</option>
                    </select>
                </div>
                <div class="form-row">
                    <label for="productType">Product Type:</label>
                    <select id="productType" name="product_type" required>
                        <option value="">Select Product Type</option>
                        <option value="Ground">Ground</option>
                        <option value="Whole Bean">Whole Bean</option>
                        <option value="Instant">Instant</option>
                    </select>
                </div>
                <div class="form-row">
                    <label for="quantity">Quantity (kg):</label>
                    <input type="number" id="quantity" name="quantity" step="0.01" required>
                </div>
                <div class="form-row">
                    <label for="productionDate">Date:</label>
                    <input type="date" id="productionDate" name="production_date" required>
                </div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" name="action" value="save_production">Save</button>
                <button type="submit" name="action" value="refresh_production" class="refresh-btn">Refresh</button>
                <button type="button" id="clearProductionForm" class="btn-secondary">Clear Form</button>
            </div>
        </form>

            <table>
                <tr>
                    <th>Production ID</th>
                    <th>Branch ID</th>
                    <th>User ID</th>
                    <th>Supplier</th>
                    <th>Coffee Type</th>
                    <th>Product Type</th>
                    <th>Quantity (kg)</th>
                    <th>CO₂ Emissions (kg)</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            <?php foreach ($data['production'] ?? [] as $production):
                // Ensure $production is an object
                if (!is_object($production)) {
                    // Potentially log an error or skip this iteration
                    continue;
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($production->getProductionId()) ?></td>
                <td><?= htmlspecialchars($production->getBranchId()) ?></td>
                <td><?= htmlspecialchars($production->getUserId()) ?></td>
                <td><?= htmlspecialchars($production->getSupplier()) ?></td>
                <td><?= htmlspecialchars($production->getCoffeeType()) ?></td>
                <td><?= htmlspecialchars($production->getProductType()) ?></td>
                <td><?= htmlspecialchars($production->getProductionQuantitiesOfCoffeeKG()) ?></td>
                <td><?= htmlspecialchars($production->getPrCarbonEmissionsKG()) ?></td>
                <td><?= htmlspecialchars(is_object($production->getActivityDate()) ? $production->getActivityDate()->format('Y-m-d') : $production->getActivityDate()) ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                        <input type="hidden" name="production_id" value="<?= $production->getProductionId() ?>">
                            <button type="submit" name="action" value="delete_production" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Packaging Tab -->
        <div id="packaging" class="tab-content">
            <h2>Packaging Management</h2>
        <form id="packagingForm" method="POST">
            <input type="hidden" id="editPackagingId" name="packaging_id" value="">
            <div class="form-grid">
                <div class="form-row">
                    <label for="packagingWaste">Packaging Waste (kg):</label>
                    <input type="number" id="packagingWaste" name="packaging_waste" step="0.01" required>
                </div>
                <div class="form-row">
                    <label for="packagingDate">Date:</label>
                    <input type="date" id="packagingDate" name="packaging_date" required>
                </div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" name="action" value="save_packaging">Save</button>
                <button type="submit" name="action" value="refresh_packaging" class="refresh-btn">Refresh</button>
                <button type="button" id="clearPackagingForm" class="btn-secondary">Clear Form</button>
            </div>
        </form>

            <table>
                <tr>
                    <th>Packaging ID</th>
                    <th>Branch ID</th>
                    <th>User ID</th>
                    <th>Waste (kg)</th>
                    <th>CO₂ Emissions (kg)</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            <?php foreach ($data['packaging'] ?? [] as $packaging):
                // Ensure $packaging is an object
                if (!is_object($packaging)) {
                    // Potentially log an error or skip this iteration
                    continue;
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($packaging->getPackagingId()) ?></td>
                <td><?= htmlspecialchars($packaging->getBranchId()) ?></td>
                <td><?= htmlspecialchars($packaging->getUserId()) ?></td>
                <td><?= htmlspecialchars($packaging->getPackagingWasteKG()) ?></td>
                <td><?= htmlspecialchars($packaging->getPaCarbonEmissionsKG()) ?></td>
                <td><?= htmlspecialchars(is_object($packaging->getActivityDate()) ? $packaging->getActivityDate()->format('Y-m-d') : $packaging->getActivityDate()) ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                        <input type="hidden" name="packaging_id" value="<?= $packaging->getPackagingId() ?>">
                            <button type="submit" name="action" value="delete_packaging" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Distribution Tab -->
        <div id="distribution" class="tab-content">
            <h2>Distribution Management</h2>
        <form id="distributionForm" method="POST">
            <input type="hidden" id="editDistributionId" name="distribution_id" value="">
            <div class="form-grid">
                <div class="form-row">
                    <label for="vehicleType">Vehicle Type:</label>
                    <select id="vehicleType" name="vehicle_type" required>
                        <option value="">Select Vehicle Type</option>
                        <option value="Minivan">Minivan</option>
                        <option value="Pickup Truck">Pickup Truck</option>
                    </select>
                </div>
                <div class="form-row">
                    <label for="numberOfVehicles">Number of Vehicles:</label>
                    <input type="number" id="numberOfVehicles" name="num_vehicles" required>
                </div>
                <div class="form-row">
                    <label for="distancePerVehicle">Distance per Vehicle (km):</label>
                    <input type="number" id="distancePerVehicle" name="distance_per_vehicle" step="0.01" required>
                </div>
                <div class="form-row">
                    <label for="distributionDate">Date:</label>
                    <input type="date" id="distributionDate" name="distribution_date" required>
                </div>
            </div>
            
            <div class="action-buttons">
                <button type="submit" name="action" value="save_distribution">Save</button>
                <button type="submit" name="action" value="refresh_distribution" class="refresh-btn">Refresh</button>
                <button type="button" id="clearDistributionForm" class="btn-secondary">Clear Form</button>
            </div>
        </form>

            <table>
                <tr>
                    <th>Distribution ID</th>
                    <th>Branch ID</th>
                    <th>User ID</th>
                    <th>Vehicle Type</th>
                    <th>Num Vehicles</th>
                    <th>Dist/Vehicle (km)</th>
                    <th>Total Dist (km)</th>
                    <th>Fuel Eff.</th>
                    <th>CO₂ Emissions (kg)</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            <?php foreach ($data['distribution'] ?? [] as $distribution):
                // Ensure $distribution is an object
                if (!is_object($distribution)) {
                    // Potentially log an error or skip this iteration
                    continue;
                }
            ?>
            <tr>
                <td><?= htmlspecialchars($distribution->getDistributionId()) ?></td>
                <td><?= htmlspecialchars($distribution->getBranchId()) ?></td>
                <td><?= htmlspecialchars($distribution->getUserId()) ?></td>
                <td><?= htmlspecialchars($distribution->getVehicleType()) ?></td>
                <td><?= htmlspecialchars($distribution->getNumberOfVehicles()) ?></td>
                <td><?= htmlspecialchars($distribution->getDistancePerVehicleKM()) ?></td>
                <td><?= htmlspecialchars($distribution->getTotalDistanceKM()) ?></td>
                <td><?= htmlspecialchars($distribution->getFuelEfficiency()) ?></td>
                <td><?= htmlspecialchars($distribution->getVCarbonEmissionsKg()) ?></td>
                <td><?= htmlspecialchars(is_object($distribution->getActivityDate()) ? $distribution->getActivityDate()->format('Y-m-d') : $distribution->getActivityDate()) ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                        <input type="hidden" name="distribution_id" value="<?= $distribution->getDistributionId() ?>">
                            <button type="submit" name="action" value="delete_distribution" class="delete-btn">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <!-- Report Tab -->
        <div id="report" class="tab-content">
            <h2>Carbon Footprint Reports</h2>
            <p>Select a branch to generate its carbon report:</p>
            
            <table>
                <tr>
                    <th>Branch ID</th>
                    <th>Location</th>
                    <th>Action</th>
                </tr>
                <?php foreach ($data['branches'] ?? [] as $branch): ?>
                <tr>
                <td><?= htmlspecialchars($branch->getBranchId()) ?></td>
                <td><?= htmlspecialchars($branch->getLocation()) ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                        <input type="hidden" name="branch_id" value="<?= $branch->getBranchId() ?>">
                            <button type="submit" name="action" value="generate_report">Generate PDF Report</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </table>
            
            <?php if (isset($data['report_status'])): ?>
                <p style="color: green;"><?= htmlspecialchars($data['report_status']) ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer Section -->
    <div class="footer">
        <p>© <?= date('Y') ?> CofaktoryCFT - Carbon Footprint Tracker</p>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            
            // Update active tab button
            document.querySelectorAll('.tabs button').forEach(button => {
                button.classList.remove('active');
            });
            
            // Find the button that was clicked and add active class
            document.querySelectorAll('.tabs button').forEach(button => {
                if (button.textContent.toLowerCase().includes(tabName.toLowerCase())) {
                    button.classList.add('active');
                }
            });
        }
        
        // Initialize date fields with today's date
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const dateInputs = document.querySelectorAll('input[type="date"]');
            dateInputs.forEach(input => {
                input.value = today;
            });
        
        // User table row click event
        const userRows = document.querySelectorAll('#usersTable .user-row');
        userRows.forEach(row => {
            row.addEventListener('click', function() {
                // Get data from row
                const userId = this.getAttribute('data-user-id');
                const userName = this.getAttribute('data-user-name');
                const userRole = this.getAttribute('data-user-role');
                const userEmail = this.getAttribute('data-user-email');
                const branchId = this.getAttribute('data-branch-id');
                const forcePasswordChange = this.getAttribute('data-force-password-change') === '1';
                
                // Populate form fields
                document.getElementById('editUserId').value = userId;
                document.getElementById('userName').value = userName;
                document.getElementById('userRole').value = userRole;
                document.getElementById('userEmail').value = userEmail;
                document.getElementById('userPassword').value = '********'; // Don't show actual password
                document.getElementById('userPassword').required = false; // Not required when editing
                
                if (branchId) {
                    document.getElementById('userBranch').value = branchId;
                } else {
                    document.getElementById('userBranch').value = '';
                }
                
                document.getElementById('forcePasswordChange').checked = forcePasswordChange;
                
                // Highlight selected row
                userRows.forEach(r => r.classList.remove('selected-row'));
                this.classList.add('selected-row');
            });
        });
        
        // Clear user form
        document.getElementById('clearUserForm').addEventListener('click', function() {
            document.getElementById('userForm').reset();
            document.getElementById('editUserId').value = '';
            document.getElementById('userPassword').required = true;
            document.querySelectorAll('#usersTable .user-row').forEach(r => r.classList.remove('selected-row'));
        });
        
        // Branch table row click event
        const branchRows = document.querySelectorAll('#branchesTable .branch-row');
        branchRows.forEach(row => {
            row.addEventListener('click', function() {
                // Get data from row
                const branchId = this.getAttribute('data-branch-id');
                const cityId = this.getAttribute('data-city-id');
                const location = this.getAttribute('data-location');
                const employees = this.getAttribute('data-employees');
                
                // Populate form fields
                document.getElementById('editBranchId').value = branchId;
                document.getElementById('cityId').value = cityId;
                document.getElementById('branchLocation').value = location;
                document.getElementById('numEmployees').value = employees;
                
                // Highlight selected row
                branchRows.forEach(r => r.classList.remove('selected-row'));
                this.classList.add('selected-row');
            });
        });
        
        // Clear branch form
        document.getElementById('clearBranchForm').addEventListener('click', function() {
            document.getElementById('branchForm').reset();
            document.getElementById('editBranchId').value = '';
            document.querySelectorAll('#branchesTable .branch-row').forEach(r => r.classList.remove('selected-row'));
        });
        
        // Add data attributes to production rows for editing
        document.querySelectorAll('table tr').forEach(row => {
            const cells = row.querySelectorAll('td');
            if (cells.length > 0) {
                const productionIdCell = cells[0];
                if (productionIdCell && productionIdCell.textContent) {
                    const productionId = productionIdCell.textContent.trim();
                    if (row.closest('#production')) {
                        row.classList.add('production-row');
                        row.setAttribute('data-production-id', productionId);
                        if (cells.length >= 9) {
                            row.setAttribute('data-supplier', cells[3].textContent.trim());
                            row.setAttribute('data-coffee-type', cells[4].textContent.trim());
                            row.setAttribute('data-product-type', cells[5].textContent.trim());
                            row.setAttribute('data-quantity', cells[6].textContent.trim());
                            row.setAttribute('data-date', cells[8].textContent.trim());
                        }
                    } else if (row.closest('#packaging')) {
                        row.classList.add('packaging-row');
                        row.setAttribute('data-packaging-id', productionId);
                        if (cells.length >= 6) {
                            row.setAttribute('data-waste', cells[3].textContent.trim());
                            row.setAttribute('data-date', cells[5].textContent.trim());
                        }
                    } else if (row.closest('#distribution')) {
                        row.classList.add('distribution-row');
                        row.setAttribute('data-distribution-id', productionId);
                        if (cells.length >= 10) {
                            row.setAttribute('data-vehicle-type', cells[3].textContent.trim());
                            row.setAttribute('data-num-vehicles', cells[4].textContent.trim());
                            row.setAttribute('data-distance', cells[5].textContent.trim());
                            row.setAttribute('data-date', cells[9].textContent.trim());
                        }
                    }
                }
            }
        });
        
        // Production row click event
        const productionRows = document.querySelectorAll('.production-row');
        productionRows.forEach(row => {
            row.addEventListener('click', function() {
                const productionId = this.getAttribute('data-production-id');
                const supplier = this.getAttribute('data-supplier');
                const coffeeType = this.getAttribute('data-coffee-type');
                const productType = this.getAttribute('data-product-type');
                const quantity = this.getAttribute('data-quantity');
                const date = this.getAttribute('data-date');
                
                // Populate form fields
                document.getElementById('editProductionId').value = productionId;
                document.getElementById('supplier').value = supplier;
                document.getElementById('coffeeType').value = coffeeType;
                document.getElementById('productType').value = productType;
                document.getElementById('quantity').value = quantity;
                document.getElementById('productionDate').value = formatDateForInput(date);
                
                // Highlight selected row
                productionRows.forEach(r => r.classList.remove('selected-row'));
                this.classList.add('selected-row');
            });
        });
        
        // Clear production form
        document.getElementById('clearProductionForm').addEventListener('click', function() {
            document.getElementById('productionForm').reset();
            document.getElementById('editProductionId').value = '';
            document.querySelectorAll('.production-row').forEach(r => r.classList.remove('selected-row'));
        });
        
        // Packaging row click event
        const packagingRows = document.querySelectorAll('.packaging-row');
        packagingRows.forEach(row => {
            row.addEventListener('click', function() {
                const packagingId = this.getAttribute('data-packaging-id');
                const waste = this.getAttribute('data-waste');
                const date = this.getAttribute('data-date');
                
                // Populate form fields
                document.getElementById('editPackagingId').value = packagingId;
                document.getElementById('packagingWaste').value = waste;
                document.getElementById('packagingDate').value = formatDateForInput(date);
                
                // Highlight selected row
                packagingRows.forEach(r => r.classList.remove('selected-row'));
                this.classList.add('selected-row');
            });
        });
        
        // Clear packaging form
        document.getElementById('clearPackagingForm').addEventListener('click', function() {
            document.getElementById('packagingForm').reset();
            document.getElementById('editPackagingId').value = '';
            document.querySelectorAll('.packaging-row').forEach(r => r.classList.remove('selected-row'));
        });
        
        // Distribution row click event
        const distributionRows = document.querySelectorAll('.distribution-row');
        distributionRows.forEach(row => {
            row.addEventListener('click', function() {
                const distributionId = this.getAttribute('data-distribution-id');
                const vehicleType = this.getAttribute('data-vehicle-type');
                const numVehicles = this.getAttribute('data-num-vehicles');
                const distance = this.getAttribute('data-distance');
                const date = this.getAttribute('data-date');
                
                // Populate form fields
                document.getElementById('editDistributionId').value = distributionId;
                document.getElementById('vehicleType').value = vehicleType;
                document.getElementById('numberOfVehicles').value = numVehicles;
                document.getElementById('distancePerVehicle').value = distance;
                document.getElementById('distributionDate').value = formatDateForInput(date);
                
                // Highlight selected row
                distributionRows.forEach(r => r.classList.remove('selected-row'));
                this.classList.add('selected-row');
            });
        });
        
        // Clear distribution form
        document.getElementById('clearDistributionForm').addEventListener('click', function() {
            document.getElementById('distributionForm').reset();
            document.getElementById('editDistributionId').value = '';
            document.querySelectorAll('.distribution-row').forEach(r => r.classList.remove('selected-row'));
        });
        
        // Helper function to format date for input fields
        function formatDateForInput(dateString) {
            try {
                const date = new Date(dateString);
                return date.toISOString().split('T')[0];
            } catch (e) {
                return '';
            }
        }
        });
    </script>
</body>
</html>