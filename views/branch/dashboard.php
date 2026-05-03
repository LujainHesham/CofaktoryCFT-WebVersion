<div class="container mt-4">
    <h2>Branch Dashboard - Branch #<?= htmlspecialchars($_SESSION['branch_id']) ?></h2>
    
    <?php if (isset($_SESSION['flash_message'])): ?>
        <div class="alert alert-<?= $_SESSION['flash_type'] ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($_SESSION['flash_message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['flash_message'], $_SESSION['flash_type']); ?>
    <?php endif; ?>

    <ul class="nav nav-tabs" id="branchTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="production-tab" data-bs-toggle="tab" data-bs-target="#production" type="button" role="tab" aria-controls="production" aria-selected="true">Production</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="packaging-tab" data-bs-toggle="tab" data-bs-target="#packaging" type="button" role="tab" aria-controls="packaging" aria-selected="false">Packaging</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="distribution-tab" data-bs-toggle="tab" data-bs-target="#distribution" type="button" role="tab" aria-controls="distribution" aria-selected="false">Distribution</button>
        </li>
    </ul>

    <div class="tab-content p-3 border border-top-0 rounded-bottom" id="branchTabContent">
        <!-- Production Tab -->
        <div class="tab-pane fade show active" id="production" role="tabpanel" aria-labelledby="production-tab">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Update Production Data</h5>
                        </div>
                        <div class="card-body">
                            <?php 
                            // Get the latest production record
                            $latestProduction = !empty($productionData) ? reset($productionData) : null;
                            ?>
                            <form method="POST" action="<?= APP_URL ?>/?controller=branch&action=updateProduction">
                                <?php if ($latestProduction): ?>
                                <input type="hidden" name="production_id" value="<?= htmlspecialchars($latestProduction->getProductionId() ?? '') ?>">
                                <?php endif; ?>
                                <div class="mb-3">
                                    <label for="supplier" class="form-label">Supplier</label>
                                    <input type="text" class="form-control" id="supplier" name="supplier" value="<?= htmlspecialchars($latestProduction ? ($latestProduction->getSupplier() ?? '') : '') ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="coffeeType" class="form-label">Coffee Type</label>
                                    <select class="form-select" id="coffeeType" name="coffeeType" required>
                                        <option value="">Select Coffee Type</option>
                                        <option value="Arabica Beans" <?= $latestProduction && $latestProduction->getCoffeeType() == 'Arabica Beans' ? 'selected' : '' ?>>Arabica Beans</option>
                                        <option value="Robusta Beans" <?= $latestProduction && $latestProduction->getCoffeeType() == 'Robusta Beans' ? 'selected' : '' ?>>Robusta Beans</option>
                                        <option value="Organic Beans" <?= $latestProduction && $latestProduction->getCoffeeType() == 'Organic Beans' ? 'selected' : '' ?>>Organic Beans</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="productType" class="form-label">Product Type</label>
                                    <select class="form-select" id="productType" name="productType" required>
                                        <option value="">Select Product Type</option>
                                        <option value="Ground" <?= $latestProduction && $latestProduction->getProductType() == 'Ground' ? 'selected' : '' ?>>Ground</option>
                                        <option value="Whole Bean" <?= $latestProduction && $latestProduction->getProductType() == 'Whole Bean' ? 'selected' : '' ?>>Whole Bean</option>
                                        <option value="Instant" <?= $latestProduction && $latestProduction->getProductType() == 'Instant' ? 'selected' : '' ?>>Instant</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">Quantity (KG)</label>
                                    <input type="number" step="0.01" min="0.01" class="form-control" id="quantity" name="quantity" value="<?= htmlspecialchars($latestProduction ? ($latestProduction->getProductionQuantitiesOfCoffeeKG() ?? '0.01') : '0.01') ?>" required>
                                </div>
                                <button type="submit" class="btn btn-primary">Update Production Data</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">Production Records</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Supplier</th>
                                            <th>Coffee Type</th>
                                            <th>Product Type</th>
                                            <th>Quantity (KG)</th>
                                            <th>Emissions (KG)</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($productionData)): ?>
                                            <tr>
                                                <td colspan="7" class="text-center">No production records found</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($productionData as $record): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($record->getProductionId() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getSupplier() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getCoffeeType() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getProductType() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getProductionQuantitiesOfCoffeeKG() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getPrCarbonEmissionsKG() ?? '') ?></td>
                                                    <td><?= $record->getActivityDate() ? htmlspecialchars($record->getActivityDate()->format('Y-m-d')) : '' ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Packaging Tab -->
        <div class="tab-pane fade" id="packaging" role="tabpanel" aria-labelledby="packaging-tab">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Update Packaging Data</h5>
                        </div>
                        <div class="card-body">
                            <?php 
                            // Get the latest packaging record
                            $latestPackaging = !empty($packagingData) ? reset($packagingData) : null;
                            ?>
                            <form method="POST" action="<?= APP_URL ?>/?controller=branch&action=updatePackaging">
                                <?php if ($latestPackaging): ?>
                                <input type="hidden" name="packaging_id" value="<?= htmlspecialchars($latestPackaging->getPackagingId() ?? '') ?>">
                                <?php endif; ?>
                                <div class="mb-3">
                                    <label for="waste" class="form-label">Packaging Waste (KG)</label>
                                    <input type="number" step="0.01" min="0" class="form-control" id="waste" name="waste" value="<?= htmlspecialchars($latestPackaging ? ($latestPackaging->getPackagingWasteKG() ?? '0') : '0') ?>" required>
                                </div>
                                <button type="submit" class="btn btn-success">Update Packaging Data</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">Packaging Records</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Waste (KG)</th>
                                            <th>Emissions (KG)</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($packagingData)): ?>
                                            <tr>
                                                <td colspan="4" class="text-center">No packaging records found</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($packagingData as $record): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($record->getPackagingId() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getPackagingWasteKG() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getPaCarbonEmissionsKG() ?? '') ?></td>
                                                    <td><?= $record->getActivityDate() ? htmlspecialchars($record->getActivityDate()->format('Y-m-d')) : '' ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Distribution Tab -->
        <div class="tab-pane fade" id="distribution" role="tabpanel" aria-labelledby="distribution-tab">
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Update Distribution Data</h5>
                        </div>
                        <div class="card-body">
                            <?php 
                            // Get the latest distribution record
                            $latestDistribution = !empty($distributionData) ? reset($distributionData) : null;
                            ?>
                            <form method="POST" action="<?= APP_URL ?>/?controller=branch&action=updateDistribution">
                                <?php if ($latestDistribution): ?>
                                <input type="hidden" name="distribution_id" value="<?= htmlspecialchars($latestDistribution->getDistributionId() ?? '') ?>">
                                <?php endif; ?>
                                <div class="mb-3">
                                    <label for="vehicleType" class="form-label">Vehicle Type</label>
                                    <select class="form-select" id="vehicleType" name="vehicleType" required>
                                        <option value="">Select Vehicle Type</option>
                                        <option value="Minivan" <?= $latestDistribution && $latestDistribution->getVehicleType() == 'Minivan' ? 'selected' : '' ?>>Minivan</option>
                                        <option value="Pickup Truck" <?= $latestDistribution && $latestDistribution->getVehicleType() == 'Pickup Truck' ? 'selected' : '' ?>>Pickup Truck</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="numVehicles" class="form-label">Number of Vehicles</label>
                                    <input type="number" min="1" class="form-control" id="numVehicles" name="numVehicles" value="<?= htmlspecialchars($latestDistribution ? ($latestDistribution->getNumberOfVehicles() ?? '1') : '1') ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="distance" class="form-label">Distance per Vehicle (KM)</label>
                                    <input type="number" step="0.01" min="0.01" class="form-control" id="distance" name="distance" value="<?= htmlspecialchars($latestDistribution ? ($latestDistribution->getDistancePerVehicleKM() ?? '0.01') : '0.01') ?>" required>
                                </div>
                                <button type="submit" class="btn btn-info">Update Distribution Data</button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">Distribution Records</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Vehicle Type</th>
                                            <th>Vehicles</th>
                                            <th>Distance/Vehicle (KM)</th>
                                            <th>Total Distance (KM)</th>
                                            <th>Emissions (KG)</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($distributionData)): ?>
                                            <tr>
                                                <td colspan="7" class="text-center">No distribution records found</td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($distributionData as $record): ?>
                                                <tr>
                                                    <td><?= htmlspecialchars($record->getDistributionId() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getVehicleType() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getNumberOfVehicles() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getDistancePerVehicleKM() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getTotalDistanceKM() ?? '') ?></td>
                                                    <td><?= htmlspecialchars($record->getVCarbonEmissionsKg() ?? '') ?></td>
                                                    <td><?= $record->getActivityDate() ? htmlspecialchars($record->getActivityDate()->format('Y-m-d')) : '' ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 