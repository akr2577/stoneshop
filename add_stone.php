<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Stone - Sacred Stone Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php
    require_once 'config/config.php';
    require_once 'config/database.php';
    require_once 'includes/Stone.php';
    require_once 'includes/ImageProcessor.php';
    require_once 'includes/StoneEnrichment.php';
    
    $message = '';
    $messageType = '';
    
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $stoneModel = new Stone();
        $imageProcessor = new ImageProcessor();
        $enrichment = new StoneEnrichment();
        
        // Validate inputs
        $stoneCode = trim($_POST['stone_code'] ?? '');
        $stoneName = trim($_POST['stone_name'] ?? '');
        $costPrice = floatval($_POST['cost_price'] ?? 0);
        $sellingPrice = floatval($_POST['selling_price'] ?? 0);
        
        // Check if stone code already exists
        if ($stoneModel->stoneCodeExists($stoneCode)) {
            $message = 'Error: Stone Code already exists. Please use a unique code.';
            $messageType = 'danger';
        } elseif (empty($stoneCode) || empty($stoneName) || $costPrice <= 0 || $sellingPrice <= 0) {
            $message = 'Error: All fields are required and prices must be greater than zero.';
            $messageType = 'danger';
        } elseif (!isset($_FILES['stone_image']) || $_FILES['stone_image']['error'] === UPLOAD_ERR_NO_FILE) {
            $message = 'Error: Please upload an image of the stone.';
            $messageType = 'danger';
        } elseif ($stoneModel->getTotalCount() >= MAX_INVENTORY_ITEMS) {
            $message = 'Error: Maximum inventory limit (' . MAX_INVENTORY_ITEMS . ' items) reached.';
            $messageType = 'danger';
        } else {
            // Process image
            $imageResult = $imageProcessor->processUpload($_FILES['stone_image'], $stoneCode);
            
            if ($imageResult['success']) {
                // Get enriched information
                $enrichedInfo = $enrichment->getEnrichedInfo($stoneName);
                
                // Prepare stone data
                $stoneData = [
                    'stone_code' => $stoneCode,
                    'stone_name' => $stoneName,
                    'cost_price' => $costPrice,
                    'selling_price' => $sellingPrice,
                    'image_filename' => $imageResult['filename'],
                    'origin_info' => $enrichedInfo['origin_info'],
                    'metaphysical_info' => $enrichedInfo['metaphysical_info'],
                    'chakra_info' => $enrichedInfo['chakra_info']
                ];
                
                // Add to database
                if ($stoneModel->addStone($stoneData)) {
                    $message = 'Success! Stone added to inventory.';
                    $messageType = 'success';
                    
                    // Clear form
                    $_POST = [];
                } else {
                    $message = 'Error: Failed to add stone to database.';
                    $messageType = 'danger';
                    // Delete uploaded image
                    $imageProcessor->deleteImage($imageResult['filename']);
                }
            } else {
                $message = 'Error: ' . $imageResult['message'];
                $messageType = 'danger';
            }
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
                        <a class="nav-link active" href="add_stone.php"><i class="fas fa-plus-circle me-1"></i>Add Stone</a>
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
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-plus-circle me-2"></i>Add New Sacred Stone</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" enctype="multipart/form-data" id="addStoneForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="stone_code" class="form-label">
                                        <i class="fas fa-barcode me-1"></i>Stone Code (ID) <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="stone_code" name="stone_code" 
                                           placeholder="e.g., AMETH001" required 
                                           pattern="[A-Za-z0-9]+" title="Alphanumeric characters only"
                                           value="<?php echo htmlspecialchars($_POST['stone_code'] ?? ''); ?>">
                                    <small class="text-muted">Unique alphanumeric code</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="stone_name" class="form-label">
                                        <i class="fas fa-gem me-1"></i>Stone Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control" id="stone_name" name="stone_name" 
                                           placeholder="e.g., Amethyst Geode" required
                                           value="<?php echo htmlspecialchars($_POST['stone_name'] ?? ''); ?>">
                                    <small class="text-muted">Common or specific name</small>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="cost_price" class="form-label">
                                        <i class="fas fa-dollar-sign me-1"></i>Cost Price <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control" id="cost_price" name="cost_price" 
                                           step="0.01" min="0.01" placeholder="0.00" required
                                           value="<?php echo htmlspecialchars($_POST['cost_price'] ?? ''); ?>">
                                    <small class="text-muted">Purchase price</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="selling_price" class="form-label">
                                        <i class="fas fa-tags me-1"></i>Selling Price <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control" id="selling_price" name="selling_price" 
                                           step="0.01" min="0.01" placeholder="0.00" required
                                           value="<?php echo htmlspecialchars($_POST['selling_price'] ?? ''); ?>">
                                    <small class="text-muted">Desired selling price</small>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="stone_image" class="form-label">
                                    <i class="fas fa-image me-1"></i>Stone Image <span class="text-danger">*</span>
                                </label>
                                <input type="file" class="form-control" id="stone_image" name="stone_image" 
                                       accept="image/jpeg,image/jpg,image/png,image/webp" required>
                                <small class="text-muted">
                                    Accepted formats: JPG, PNG, WEBP (Max: <?php echo MAX_FILE_SIZE / 1024 / 1024; ?>MB)
                                    <br>Image will be automatically optimized to <?php echo IMAGE_MAX_WIDTH; ?>x<?php echo IMAGE_MAX_HEIGHT; ?>px
                                </small>
                                <div id="imagePreview" class="mt-2"></div>
                            </div>
                            
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Auto-Enrichment:</strong> The system will automatically search and add information about 
                                the stone's origin, metaphysical properties, and chakra connections based on the stone name.
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="fas fa-save me-2"></i>Add Stone to Inventory
                                </button>
                                <a href="index.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Image preview
        document.getElementById('stone_image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = '<img src="' + e.target.result + '" class="img-thumbnail" style="max-width: 300px;">';
                };
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '';
            }
        });
        
        // Calculate profit margin
        const costInput = document.getElementById('cost_price');
        const sellingInput = document.getElementById('selling_price');
        
        function updateMargin() {
            const cost = parseFloat(costInput.value) || 0;
            const selling = parseFloat(sellingInput.value) || 0;
            
            if (cost > 0 && selling > 0) {
                const profit = selling - cost;
                const margin = ((profit / cost) * 100).toFixed(2);
                console.log('Profit: $' + profit.toFixed(2) + ' | Margin: ' + margin + '%');
            }
        }
        
        costInput.addEventListener('input', updateMargin);
        sellingInput.addEventListener('input', updateMargin);
    </script>
</body>
</html>
