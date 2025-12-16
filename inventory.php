<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Inventory - Sacred Stone Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config/config.php';
    require_once 'includes/Stone.php';
    
    $stoneModel = new Stone();
    $filter = $_GET['filter'] ?? 'all';
    
    $stones = match($filter) {
        'sold' => $stoneModel->getAllStones('Sold', 3000),
        'available' => $stoneModel->getAllStones('Not Sold', 3000),
        default => $stoneModel->getAllStones(null, 3000)
    };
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
                        <a class="nav-link" href="reports.php"><i class="fas fa-chart-bar me-1"></i>Sales Reports</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <div class="row mb-4">
            <div class="col-md-6">
                <h2><i class="fas fa-boxes me-2"></i>Complete Inventory</h2>
            </div>
            <div class="col-md-6 text-end">
                <div class="btn-group" role="group">
                    <a href="?filter=all" class="btn btn-<?php echo $filter === 'all' ? 'primary' : 'outline-primary'; ?>">
                        <i class="fas fa-th me-1"></i>All
                    </a>
                    <a href="?filter=available" class="btn btn-<?php echo $filter === 'available' ? 'warning' : 'outline-warning'; ?>">
                        <i class="fas fa-gem me-1"></i>Available
                    </a>
                    <a href="?filter=sold" class="btn btn-<?php echo $filter === 'sold' ? 'success' : 'outline-success'; ?>">
                        <i class="fas fa-check-circle me-1"></i>Sold
                    </a>
                </div>
            </div>
        </div>
        
        <?php if (count($stones) > 0): ?>
            <div class="row mb-3">
                <div class="col">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Showing <strong><?php echo count($stones); ?></strong> stone(s)
                    </div>
                </div>
            </div>
            
            <div class="row">
                <?php foreach ($stones as $stone): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm <?php echo $stone['sale_status'] === 'Sold' ? 'border-success' : 'border-warning'; ?>">
                            <div class="position-relative">
                                <img src="uploads/stones/<?php echo htmlspecialchars($stone['image_filename']); ?>" 
                                     class="card-img-top" 
                                     alt="<?php echo htmlspecialchars($stone['stone_name']); ?>"
                                     style="height: 250px; object-fit: cover;">
                                <?php if ($stone['sale_status'] === 'Sold'): ?>
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-success fs-6">SOLD</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($stone['stone_name']); ?></h5>
                                <p class="mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-barcode me-1"></i>
                                        <code><?php echo htmlspecialchars($stone['stone_code']); ?></code>
                                    </small>
                                </p>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="text-muted small">Cost:</span>
                                    <span>$<?php echo number_format($stone['cost_price'], 2); ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted small">Price:</span>
                                    <span class="text-success fw-bold">$<?php echo number_format($stone['selling_price'], 2); ?></span>
                                </div>
                                <a href="presentation.php?stone_code=<?php echo urlencode($stone['stone_code']); ?>&search=1" 
                                   class="btn btn-primary w-100">
                                    <i class="fas fa-eye me-1"></i>View Details
                                </a>
                            </div>
                            <div class="card-footer text-muted small">
                                <i class="fas fa-clock me-1"></i>
                                Added: <?php echo date('M j, Y', strtotime($stone['created_at'])); ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No stones found</h4>
                <p class="text-muted">
                    <?php
                    echo match($filter) {
                        'sold' => 'No stones have been sold yet.',
                        'available' => 'No stones available for sale.',
                        default => 'Your inventory is empty. Add your first stone to get started.'
                    };
                    ?>
                </p>
                <?php if ($filter === 'all'): ?>
                    <a href="add_stone.php" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i>Add First Stone
                    </a>
                <?php else: ?>
                    <a href="inventory.php" class="btn btn-secondary">
                        <i class="fas fa-list me-2"></i>View All Inventory
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
