<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sacred Stone Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config/config.php';
    require_once 'includes/Stone.php';
    
    $stoneModel = new Stone();
    $inventorySummary = $stoneModel->getInventorySummary();
    $salesStats = $stoneModel->getSalesStatistics();
    $recentStones = $stoneModel->getAllStones(null, 8);
    
    $totalStones = $inventorySummary['total_stones'] ?? 0;
    $unsoldCount = $inventorySummary['unsold_count'] ?? 0;
    $soldCount = $inventorySummary['sold_count'] ?? 0;
    $totalRevenue = $salesStats['total_revenue'] ?? 0;
    $totalProfit = $salesStats['total_profit'] ?? 0;
    $inventoryCapacity = ($totalStones / MAX_INVENTORY_ITEMS) * 100;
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
                        <a class="nav-link active" href="index.php"><i class="fas fa-home me-1"></i>Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="add_stone.php"><i class="fas fa-plus-circle me-1"></i>Add Stone</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="presentation.php"><i class="fas fa-search me-1"></i>Search & Present</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php"><i class="fas fa-chart-bar me-1"></i>Sales Reports</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <!-- Welcome Header -->
        <div class="row mb-4">
            <div class="col">
                <h2><i class="fas fa-tachometer-alt me-2"></i>Dashboard Overview</h2>
                <p class="text-muted">Welcome to your Sacred Stone Inventory Management System</p>
            </div>
        </div>
        
        <!-- Quick Stats Cards -->
        <div class="row mb-4">
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow h-100">
                    <div class="card-body text-center">
                        <div class="text-primary mb-2">
                            <i class="fas fa-boxes fa-2x"></i>
                        </div>
                        <h3 class="mb-1"><?php echo $totalStones; ?></h3>
                        <p class="text-muted mb-0">Total Stones</p>
                        <small class="text-muted">
                            <?php echo number_format($inventoryCapacity, 1); ?>% of capacity
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow h-100 border-success">
                    <div class="card-body text-center">
                        <div class="text-success mb-2">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                        <h3 class="mb-1"><?php echo $soldCount; ?></h3>
                        <p class="text-muted mb-0">Stones Sold</p>
                        <small class="text-success">
                            Revenue: $<?php echo number_format($totalRevenue, 2); ?>
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow h-100 border-warning">
                    <div class="card-body text-center">
                        <div class="text-warning mb-2">
                            <i class="fas fa-gem fa-2x"></i>
                        </div>
                        <h3 class="mb-1"><?php echo $unsoldCount; ?></h3>
                        <p class="text-muted mb-0">Available Stones</p>
                        <small class="text-warning">
                            Ready for sale
                        </small>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 mb-3">
                <div class="card shadow h-100 border-info">
                    <div class="card-body text-center">
                        <div class="text-info mb-2">
                            <i class="fas fa-chart-line fa-2x"></i>
                        </div>
                        <h3 class="mb-1">$<?php echo number_format($totalProfit, 2); ?></h3>
                        <p class="text-muted mb-0">Total Profit</p>
                        <small class="text-info">
                            All time earnings
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <a href="add_stone.php" class="btn btn-primary w-100 btn-lg">
                                    <i class="fas fa-plus-circle d-block mb-2 fa-2x"></i>
                                    Add New Stone
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="presentation.php" class="btn btn-success w-100 btn-lg">
                                    <i class="fas fa-search d-block mb-2 fa-2x"></i>
                                    Search & Present
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="reports.php" class="btn btn-info w-100 btn-lg">
                                    <i class="fas fa-chart-bar d-block mb-2 fa-2x"></i>
                                    View Reports
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="inventory.php" class="btn btn-warning w-100 btn-lg">
                                    <i class="fas fa-list d-block mb-2 fa-2x"></i>
                                    View All Inventory
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Recent Additions -->
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-clock me-2"></i>Recently Added Stones</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($recentStones) > 0): ?>
                            <div class="row">
                                <?php foreach ($recentStones as $stone): ?>
                                    <div class="col-lg-3 col-md-4 col-sm-6 mb-3">
                                        <div class="card h-100 <?php echo $stone['sale_status'] === 'Sold' ? 'border-success' : ''; ?>">
                                            <img src="uploads/stones/<?php echo htmlspecialchars($stone['image_filename']); ?>" 
                                                 class="card-img-top" 
                                                 alt="<?php echo htmlspecialchars($stone['stone_name']); ?>"
                                                 style="height: 200px; object-fit: cover;">
                                            <div class="card-body p-2">
                                                <h6 class="card-title mb-1" style="font-size: 0.9rem;">
                                                    <?php echo htmlspecialchars($stone['stone_name']); ?>
                                                </h6>
                                                <p class="mb-1">
                                                    <small class="text-muted">
                                                        <code><?php echo htmlspecialchars($stone['stone_code']); ?></code>
                                                    </small>
                                                </p>
                                                <p class="mb-1">
                                                    <small>
                                                        <strong>Price:</strong> 
                                                        <span class="text-success">
                                                            $<?php echo number_format($stone['selling_price'], 2); ?>
                                                        </span>
                                                    </small>
                                                </p>
                                                <p class="mb-2">
                                                    <?php if ($stone['sale_status'] === 'Sold'): ?>
                                                        <span class="badge bg-success">Sold</span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning text-dark">Available</span>
                                                    <?php endif; ?>
                                                </p>
                                                <a href="presentation.php?stone_code=<?php echo urlencode($stone['stone_code']); ?>&search=1" 
                                                   class="btn btn-sm btn-outline-primary w-100">
                                                    <i class="fas fa-eye me-1"></i>View Details
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <?php if ($totalStones > 8): ?>
                                <div class="text-center mt-3">
                                    <a href="inventory.php" class="btn btn-primary">
                                        <i class="fas fa-list me-2"></i>View All <?php echo $totalStones; ?> Stones
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div class="text-center py-5">
                                <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">No stones in inventory yet</h5>
                                <p class="text-muted">Start by adding your first sacred stone</p>
                                <a href="add_stone.php" class="btn btn-primary">
                                    <i class="fas fa-plus-circle me-2"></i>Add First Stone
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- System Info -->
        <div class="row mt-4">
            <div class="col">
                <div class="card shadow">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <i class="fas fa-database text-primary mb-2"></i>
                                <p class="mb-0"><strong>Inventory Capacity</strong></p>
                                <div class="progress mt-2" style="height: 20px;">
                                    <div class="progress-bar bg-<?php echo $inventoryCapacity > 80 ? 'danger' : ($inventoryCapacity > 50 ? 'warning' : 'success'); ?>" 
                                         role="progressbar" 
                                         style="width: <?php echo $inventoryCapacity; ?>%">
                                        <?php echo $totalStones; ?> / <?php echo MAX_INVENTORY_ITEMS; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 border-start">
                                <i class="fas fa-clock text-info mb-2"></i>
                                <p class="mb-0"><strong>System Version</strong></p>
                                <p class="mb-0"><?php echo APP_VERSION; ?></p>
                            </div>
                            <div class="col-md-4 border-start">
                                <i class="fas fa-calendar text-success mb-2"></i>
                                <p class="mb-0"><strong>Current Date</strong></p>
                                <p class="mb-0"><?php echo date('F j, Y'); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <footer class="mt-5 py-3 bg-light">
        <div class="container text-center text-muted">
            <p class="mb-0">
                <i class="fas fa-gem me-1"></i>
                Sacred Stone Inventory Management System &copy; <?php echo date('Y'); ?>
            </p>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
