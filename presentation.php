<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stone Presentation - Sacred Stone Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
        .stone-display {
            display: none;
        }
        .stone-display.active {
            display: block;
        }
        .stone-image {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .info-card {
            background: #f8f9fa;
            border-left: 4px solid #0d6efd;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .price-badge {
            font-size: 1.5rem;
            padding: 10px 20px;
        }
        .sold-overlay {
            position: relative;
        }
        .sold-banner {
            position: absolute;
            top: 20px;
            right: -40px;
            background: #dc3545;
            color: white;
            padding: 10px 50px;
            transform: rotate(45deg);
            font-weight: bold;
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
            z-index: 10;
        }
    </style>
</head>
<body>
    <?php
    require_once 'config/config.php';
    require_once 'includes/Stone.php';
    
    $stoneModel = new Stone();
    $stone = null;
    $searchPerformed = false;
    
    // Handle search
    if (isset($_GET['search']) && !empty($_GET['stone_code'])) {
        $stoneCode = trim($_GET['stone_code']);
        $stone = $stoneModel->getStoneByCode($stoneCode);
        $searchPerformed = true;
    }
    
    // Handle sale toggle
    if (isset($_POST['toggle_sale']) && !empty($_POST['stone_code'])) {
        $stoneCode = trim($_POST['stone_code']);
        $currentStone = $stoneModel->getStoneByCode($stoneCode);
        
        if ($currentStone) {
            if ($currentStone['sale_status'] === 'Not Sold') {
                $stoneModel->markAsSold($stoneCode);
            } else {
                $stoneModel->markAsNotSold($stoneCode);
            }
            // Refresh stone data
            $stone = $stoneModel->getStoneByCode($stoneCode);
        }
    }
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
                        <a class="nav-link active" href="presentation.php"><i class="fas fa-search me-1"></i>Search & Present</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="reports.php"><i class="fas fa-chart-bar me-1"></i>Sales Reports</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <!-- Search Section -->
        <div class="row mb-4">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow">
                    <div class="card-body">
                        <form method="GET" class="row g-3" id="searchForm">
                            <div class="col-md-9">
                                <label for="stone_code" class="form-label">
                                    <i class="fas fa-search me-1"></i>Enter Stone Code
                                </label>
                                <input type="text" class="form-control form-control-lg" id="stone_code" 
                                       name="stone_code" placeholder="e.g., AMETH001" autofocus
                                       value="<?php echo htmlspecialchars($_GET['stone_code'] ?? ''); ?>">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" name="search" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-search me-2"></i>Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stone Display Section -->
        <?php if ($searchPerformed): ?>
            <?php if ($stone): ?>
                <div class="stone-display active">
                    <div class="row">
                        <!-- Image Column -->
                        <div class="col-lg-5 mb-4">
                            <div class="card shadow sold-overlay">
                                <?php if ($stone['sale_status'] === 'Sold'): ?>
                                    <div class="sold-banner">SOLD</div>
                                <?php endif; ?>
                                <div class="card-body text-center" style="overflow: hidden;">
                                    <img src="uploads/stones/<?php echo htmlspecialchars($stone['image_filename']); ?>" 
                                         alt="<?php echo htmlspecialchars($stone['stone_name']); ?>" 
                                         class="stone-image">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Information Column -->
                        <div class="col-lg-7">
                            <div class="card shadow mb-3">
                                <div class="card-header bg-primary text-white">
                                    <h3 class="mb-0">
                                        <i class="fas fa-gem me-2"></i>
                                        <?php echo htmlspecialchars($stone['stone_name']); ?>
                                    </h3>
                                    <small>Code: <?php echo htmlspecialchars($stone['stone_code']); ?></small>
                                </div>
                                <div class="card-body">
                                    <!-- Pricing Information -->
                                    <div class="row mb-3">
                                        <div class="col-6 text-center">
                                            <span class="badge bg-secondary price-badge">
                                                <i class="fas fa-dollar-sign"></i>
                                                <?php echo number_format($stone['cost_price'], 2); ?>
                                            </span>
                                            <div class="text-muted small mt-1">Cost Price</div>
                                        </div>
                                        <div class="col-6 text-center">
                                            <span class="badge bg-success price-badge">
                                                <i class="fas fa-tags"></i>
                                                <?php echo number_format($stone['selling_price'], 2); ?>
                                            </span>
                                            <div class="text-muted small mt-1">Selling Price</div>
                                        </div>
                                    </div>
                                    
                                    <!-- Sale Status & Toggle -->
                                    <div class="text-center mb-3">
                                        <form method="POST" id="toggleSaleForm">
                                            <input type="hidden" name="stone_code" value="<?php echo htmlspecialchars($stone['stone_code']); ?>">
                                            <?php if ($stone['sale_status'] === 'Not Sold'): ?>
                                                <button type="submit" name="toggle_sale" class="btn btn-success btn-lg">
                                                    <i class="fas fa-check-circle me-2"></i>Mark as Sold
                                                </button>
                                            <?php else: ?>
                                                <button type="submit" name="toggle_sale" class="btn btn-warning btn-lg">
                                                    <i class="fas fa-undo me-2"></i>Mark as Not Sold
                                                </button>
                                            <?php endif; ?>
                                        </form>
                                        <?php if ($stone['sale_status'] === 'Sold' && $stone['sold_at']): ?>
                                            <small class="text-muted d-block mt-2">
                                                Sold on: <?php echo date('F j, Y g:i A', strtotime($stone['sold_at'])); ?>
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <hr>
                                    
                                    <!-- Origin Information -->
                                    <div class="info-card">
                                        <h5 class="text-primary">
                                            <i class="fas fa-map-marker-alt me-2"></i>Origin & Source
                                        </h5>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($stone['origin_info'])); ?></p>
                                    </div>
                                    
                                    <!-- Metaphysical Properties -->
                                    <div class="info-card">
                                        <h5 class="text-primary">
                                            <i class="fas fa-star me-2"></i>Metaphysical Properties
                                        </h5>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($stone['metaphysical_info'])); ?></p>
                                    </div>
                                    
                                    <!-- Chakra Connection -->
                                    <div class="info-card">
                                        <h5 class="text-primary">
                                            <i class="fas fa-circle-notch me-2"></i>Chakra Connection
                                        </h5>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($stone['chakra_info'])); ?></p>
                                    </div>
                                    
                                    <div class="text-muted small mt-3">
                                        <i class="fas fa-clock me-1"></i>Added: <?php echo date('F j, Y', strtotime($stone['created_at'])); ?>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Quick Actions -->
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('stone_code').focus(); document.getElementById('stone_code').select();">
                                    <i class="fas fa-search me-2"></i>Search Another Stone
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Stone Not Found!</strong> No stone with code "<?php echo htmlspecialchars($_GET['stone_code']); ?>" exists in the inventory.
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center text-muted mt-5">
                <i class="fas fa-search fa-4x mb-3"></i>
                <h4>Enter a Stone Code to begin presentation</h4>
                <p>Search for a stone by its unique code to view details and manage sales</p>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus on input after form submission
        window.addEventListener('load', function() {
            const input = document.getElementById('stone_code');
            if (input && input.value === '') {
                input.focus();
            }
        });
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K to focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                document.getElementById('stone_code').focus();
                document.getElementById('stone_code').select();
            }
        });
    </script>
</body>
</html>
