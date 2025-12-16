<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Reports - Sacred Stone Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config/config.php';
    require_once 'includes/Stone.php';
    
    $stoneModel = new Stone();
    $salesStats = $stoneModel->getSalesStatistics();
    $inventorySummary = $stoneModel->getInventorySummary();
    $recentSales = $stoneModel->getRecentSales(20);
    
    // Calculate additional metrics
    $totalRevenue = $salesStats['total_revenue'] ?? 0;
    $totalCost = $salesStats['total_cost'] ?? 0;
    $totalProfit = $salesStats['total_profit'] ?? 0;
    $stonesSold = $salesStats['total_stones_sold'] ?? 0;
    
    $totalStones = $inventorySummary['total_stones'] ?? 0;
    $unsoldCount = $inventorySummary['unsold_count'] ?? 0;
    $soldCount = $inventorySummary['sold_count'] ?? 0;
    $unsoldInventoryValue = $inventorySummary['unsold_inventory_value'] ?? 0;
    $potentialRevenue = $inventorySummary['potential_revenue'] ?? 0;
    
    $avgSalePrice = $stonesSold > 0 ? $totalRevenue / $stonesSold : 0;
    $profitMargin = $totalRevenue > 0 ? ($totalProfit / $totalRevenue) * 100 : 0;
    ?>
    
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-gem me-2"></i>Sacred Stone Inventory
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home me-1"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_stone.php"><i class="fas fa-plus-circle me-1"></i>Add Stone</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="presentation.php"><i class="fas fa-search me-1"></i>Search & Present</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="reports.php"><i class="fas fa-chart-bar me-1"></i>Sales Reports</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col">
                <h2><i class="fas fa-chart-line me-2"></i>Sales Summary & Analytics</h2>
            </div>
            <div class="col-auto">
                <button class="btn btn-success" onclick="window.print()">
                    <i class="fas fa-print me-2"></i>Print Report
                </button>
            </div>
        </div>
        
        <!-- Sales Statistics -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-success shadow">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 opacity-75">Total Revenue</h6>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-dollar-sign"></i><?php echo number_format($totalRevenue, 2); ?>
                        </h3>
                        <small class="opacity-75">From <?php echo $stonesSold; ?> sales</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-info shadow">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 opacity-75">Total Profit</h6>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-chart-line"></i><?php echo number_format($totalProfit, 2); ?>
                        </h3>
                        <small class="opacity-75"><?php echo number_format($profitMargin, 1); ?>% margin</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-warning shadow">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 opacity-75">Stones Sold</h6>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-check-circle"></i><?php echo $soldCount; ?>
                        </h3>
                        <small class="opacity-75">of <?php echo $totalStones; ?> total</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-white bg-primary shadow">
                    <div class="card-body">
                        <h6 class="card-subtitle mb-2 opacity-75">Avg Sale Price</h6>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-calculator"></i><?php echo number_format($avgSalePrice, 2); ?>
                        </h3>
                        <small class="opacity-75">per stone</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Inventory Status -->
        <div class="row mb-4">
            <div class="col-lg-6 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-warehouse me-2"></i>Inventory Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 border-end">
                                <h4 class="text-primary"><?php echo $unsoldCount; ?></h4>
                                <p class="text-muted mb-0">Unsold Stones</p>
                                <small class="text-success">
                                    Value: $<?php echo number_format($unsoldInventoryValue, 2); ?>
                                </small>
                            </div>
                            <div class="col-6">
                                <h4 class="text-success"><?php echo $soldCount; ?></h4>
                                <p class="text-muted mb-0">Sold Stones</p>
                                <small class="text-info">
                                    <?php echo $totalStones > 0 ? number_format(($soldCount / $totalStones) * 100, 1) : 0; ?>% sold rate
                                </small>
                            </div>
                        </div>
                        <hr>
                        <div class="progress" style="height: 25px;">
                            <?php $soldPercentage = $totalStones > 0 ? ($soldCount / $totalStones) * 100 : 0; ?>
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: <?php echo $soldPercentage; ?>%">
                                <?php echo number_format($soldPercentage, 1); ?>% Sold
                            </div>
                            <div class="progress-bar bg-warning" role="progressbar" 
                                 style="width: <?php echo 100 - $soldPercentage; ?>%">
                                <?php echo number_format(100 - $soldPercentage, 1); ?>% Available
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-coins me-2"></i>Financial Overview</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Total Investment (Cost):</strong></td>
                                <td class="text-end">$<?php echo number_format($totalCost, 2); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Total Revenue (Sales):</strong></td>
                                <td class="text-end text-success">$<?php echo number_format($totalRevenue, 2); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Net Profit:</strong></td>
                                <td class="text-end text-info">
                                    <strong>$<?php echo number_format($totalProfit, 2); ?></strong>
                                </td>
                            </tr>
                            <tr class="border-top">
                                <td><strong>Unsold Inventory Value:</strong></td>
                                <td class="text-end">$<?php echo number_format($unsoldInventoryValue, 2); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Potential Revenue:</strong></td>
                                <td class="text-end text-warning">$<?php echo number_format($potentialRevenue, 2); ?></td>
                            </tr>
                            <tr>
                                <td><strong>Potential Profit:</strong></td>
                                <td class="text-end">
                                    $<?php echo number_format($potentialRevenue - $unsoldInventoryValue, 2); ?>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Sales Table -->
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Recent Sales Transactions</h5>
            </div>
            <div class="card-body">
                <?php if (count($recentSales) > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Stone Code</th>
                                    <th>Stone Name</th>
                                    <th class="text-end">Cost</th>
                                    <th class="text-end">Selling Price</th>
                                    <th class="text-end">Profit</th>
                                    <th class="text-end">Margin %</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentSales as $sale): ?>
                                    <?php $margin = $sale['selling_price'] > 0 ? ($sale['profit'] / $sale['selling_price']) * 100 : 0; ?>
                                    <tr>
                                        <td><?php echo date('M j, Y g:i A', strtotime($sale['sale_date'])); ?></td>
                                        <td><code><?php echo htmlspecialchars($sale['stone_code']); ?></code></td>
                                        <td><?php echo htmlspecialchars($sale['stone_name']); ?></td>
                                        <td class="text-end">$<?php echo number_format($sale['cost_price'], 2); ?></td>
                                        <td class="text-end text-success">
                                            <strong>$<?php echo number_format($sale['selling_price'], 2); ?></strong>
                                        </td>
                                        <td class="text-end text-info">
                                            $<?php echo number_format($sale['profit'], 2); ?>
                                        </td>
                                        <td class="text-end">
                                            <span class="badge bg-<?php echo $margin >= 30 ? 'success' : ($margin >= 15 ? 'warning' : 'secondary'); ?>">
                                                <?php echo number_format($margin, 1); ?>%
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3"><strong>TOTALS:</strong></td>
                                    <td class="text-end"><strong>$<?php echo number_format($totalCost, 2); ?></strong></td>
                                    <td class="text-end text-success">
                                        <strong>$<?php echo number_format($totalRevenue, 2); ?></strong>
                                    </td>
                                    <td class="text-end text-info">
                                        <strong>$<?php echo number_format($totalProfit, 2); ?></strong>
                                    </td>
                                    <td class="text-end">
                                        <span class="badge bg-info">
                                            <?php echo number_format($profitMargin, 1); ?>%
                                        </span>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info text-center mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        No sales transactions recorded yet. Start selling stones to see data here!
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
