<?php
$type = $_GET['type'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT Equipment Master List 2026 - MINES and GEOSCIENCES BUREAU XI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .header { 
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); 
            color: white; 
            padding: 30px 0; 
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header h1 { font-size: 28px; font-weight: 700; margin-bottom: 5px; }
        .header p { margin: 5px 0 0 0; opacity: 0.9; font-size: 14px; }
        .stats-card { 
            background: white; 
            border-radius: 10px; 
            padding: 20px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
            transition: transform 0.3s;
        }
        .stats-card:hover { transform: translateY(-5px); }
        .stats-card h3 { font-size: 32px; font-weight: 700; margin-bottom: 5px; }
        .card { 
            border: none; 
            border-radius: 10px; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.05); 
        }
        .card-header { 
            background: white; 
            border-bottom: 1px solid #e9ecef; 
            padding: 20px; 
            font-weight: 600; 
        }
        .table th { 
            background: #1e3c72 !important; 
            color: white !important; 
            font-weight: 600; 
            padding: 12px; 
        }
        .table td { padding: 10px; vertical-align: middle; }
        .badge { 
            padding: 5px 10px; 
            border-radius: 5px; 
            font-size: 12px; 
            font-weight: 600; 
        }
        .badge-success { background: #28a745; color: white; }
        .badge-warning { background: #ffc107; color: #333; }
        .badge-danger { background: #dc3545; color: white; }
        .btn-export { 
            margin: 2px; 
            border-radius: 5px; 
            font-size: 13px; 
        }
        .footer { 
            text-align: center; 
            margin-top: 30px; 
            padding: 20px; 
            color: #666; 
            font-size: 12px; 
            border-top: 1px solid #dee2e6; 
        }
    </style>
</head>
<body>

<!-- Hamburger Button (Left Top) -->
<div class="position-fixed top-0 start-0 p-3" style="z-index: 1050;">
    <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#leftSidebar" aria-controls="leftSidebar">
        <i class="fas fa-bars"></i> Menu
    </button>
</div>

<!-- Left Sidebar (Offcanvas Left Panel) -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="leftSidebar" aria-labelledby="leftSidebarLabel">
    <div class="offcanvas-header" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white;">
        <h5 class="offcanvas-title" id="leftSidebarLabel"><i class="fas fa-desktop me-2"></i> MGB XI Inventory</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <ul class="nav flex-column nav-pills">
            <li class="nav-item">
                <a class="nav-link <?php echo (!isset($_GET['type']) || $_GET['type'] == '') ? 'active' : ''; ?>" href="inventory.php">
                    <i class="fas fa-desktop me-2"></i> All Equipment
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['type']) && $_GET['type'] == 'Laptop') ? 'active' : ''; ?>" href="inventory.php?type=Laptop">
                    <i class="fas fa-laptop me-2"></i> Laptop
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['type']) && $_GET['type'] == 'Desktop') ? 'active' : ''; ?>" href="inventory.php?type=Desktop">
                    <i class="fas fa-desktop me-2"></i> Desktop
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['type']) && $_GET['type'] == 'Printer') ? 'active' : ''; ?>" href="inventory.php?type=Printer">
                    <i class="fas fa-print me-2"></i> Printer
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['type']) && $_GET['type'] == 'Scanner') ? 'active' : ''; ?>" href="inventory.php?type=Scanner">
                    <i class="fas fa-scanner me-2"></i> Scanner
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo (isset($_GET['type']) && $_GET['type'] == 'Monitor') ? 'active' : ''; ?>" href="inventory.php?type=Monitor">
                    <i class="fas fa-tv me-2"></i> Monitor
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <i class="fas fa-boxes me-2"></i> Supply
                </a>
            </li>
        </ul>
    </div>
</div>

<div class="header" style="margin-top: 80px;">
    <div class="container" style="padding-left: 120px;">
        <h1><i class="fas fa-desktop me-2"></i> MINES AND GEOSCIENCES BUREAU - XI</h1>
        <p><i class="fas fa-calendar me-1"></i> ICT Equipment Master List - As of 2026</p>
    </div>
</div>

<div class="container-fluid">
    <?php
    try {
        $db = new PDO('mysql:host=127.0.0.1;dbname=inventory_system', 'root', '');
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Get filters
        $location = $_GET['location'] ?? '';
        $status = $_GET['status'] ?? '';
        $search = $_GET['search'] ?? '';
        
        // Build query
        $where = [];
        $params = [];
        if ($location) { $where[] = "location_division = ?"; $params[] = $location; }
        if ($status) { $where[] = "status = ?"; $params[] = $status; }
        if ($search) { 
            $where[] = "(equipment_description LIKE ? OR property_no LIKE ? OR serial_number LIKE ?)"; 
            $params[] = "%$search%"; 
            $params[] = "%$search%"; 
            $params[] = "%$search%"; 
        }
        if ($type) { $where[] = "equipment_description LIKE ?"; $params[] = "%$type%"; }
        
        $sql = "SELECT * FROM ict_equipment";
        if ($where) { $sql .= " WHERE " . implode(' AND ', $where); }
        $sql .= " ORDER BY item_number";
        
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $equipment = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Stats
        $total = $db->query("SELECT COUNT(*) FROM ict_equipment")->fetchColumn();
        $active = $db->query("SELECT COUNT(*) FROM ict_equipment WHERE status = 'Active'")->fetchColumn();
        $totalValue = $db->query("SELECT SUM(acquisition_cost) FROM ict_equipment")->fetchColumn();
        $locations = $db->query("SELECT DISTINCT location_division FROM ict_equipment ORDER BY location_division")->fetchAll(PDO::FETCH_COLUMN);
        
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>Database connection error: " . $e->getMessage() . "</div>";
        exit;
    }
    ?>
    
    <!-- Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="fas fa-boxes fa-2x text-primary mb-2"></i>
                <h3 class="text-primary"><?php echo number_format($total); ?></h3>
                <p class="text-muted mb-0">Total Items</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <h3 class="text-success"><?php echo number_format($active); ?></h3>
                <p class="text-muted mb-0">Active Items</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="fas fa-peso-sign fa-2x text-info mb-2"></i>
                <h3 class="text-info">₱<?php echo number_format($totalValue, 2); ?></h3>
                <p class="text-muted mb-0">Total Value</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card text-center">
                <i class="fas fa-map-marker-alt fa-2x text-warning mb-2"></i>
                <h3 class="text-warning"><?php echo count($locations); ?></h3>
                <p class="text-muted mb-0">Locations</p>
            </div>
        </div>
    </div>
    
    <!-- Filters & Table -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span><i class="fas fa-list me-2"></i> ICT Equipment Inventory</span>
            <div>
                <a href="?export=excel" class="btn btn-success btn-sm btn-export">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
                <a href="?export=pdf" class="btn btn-danger btn-sm btn-export">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Filters -->
            <form method="GET" class="row g-3 mb-4">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Search by description, property no, serial..." 
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <select name="location" class="form-select">
                        <option value="">All Locations</option>
                        <?php foreach($locations as $loc): ?>
                        <option value="<?php echo htmlspecialchars($loc); ?>" 
                                <?php echo $location == $loc ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($loc); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="Active" <?php echo $status == 'Active' ? 'selected' : ''; ?>>Active</option>
                        <option value="Inactive" <?php echo $status == 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                        <option value="Under Repair" <?php echo $status == 'Under Repair' ? 'selected' : ''; ?>>Under Repair</option>
                        <option value="Disposed" <?php echo $status == 'Disposed' ? 'selected' : ''; ?>>Disposed</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
            
            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item No.</th>
                            <th>Location/Division</th>
                            <th>Property No.</th>
                            <th>Equipment Description</th>
                            <th>Serial Number</th>
                            <th>Acquisition Date</th>
                            <th>Cost</th>
                            <th>Status</th>
                            <th>User</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($equipment)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted">No equipment found.</td>
                        </tr>
                        <?php else: ?>
                        <?php foreach($equipment as $index => $item): ?>
                        <tr>
                            <td><?php echo $index + 1; ?></td>
                            <td><?php echo $item['item_number']; ?></td>
                            <td><span class="badge bg-primary"><?php echo htmlspecialchars($item['location_division']); ?></span></td>
                            <td><strong><?php echo htmlspecialchars($item['property_no']); ?></strong></td>
                            <td><?php echo htmlspecialchars($item['equipment_description']); ?></td>
                            <td><?php echo htmlspecialchars($item['serial_number']); ?></td>
                            <td><?php echo $item['acquisition_date'] ?: '-'; ?></td>
                            <td class="text-right">₱<?php echo number_format($item['acquisition_cost'], 2); ?></td>
                            <td>
                                <?php 
                                $badgeClass = $item['status'] == 'Active' ? 'badge-success' : 
                                            ($item['status'] == 'Under Repair' ? 'badge-warning' : 'badge-danger');
                                ?>
                                <span class="badge <?php echo $badgeClass; ?>">
                                    <?php echo $item['status']; ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($item['user_assigned'] ?? '-'); ?></td>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="7" class="text-right"><strong>Total Items:</strong></td>
                            <td colspan="2"><strong><?php echo count($equipment); ?> items</strong></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <div class="footer">
        <p>Generated on <?php echo date('F d, Y h:i A'); ?> | ICT Inventory System 2026 | MINES AND GEOSCIENCES BUREAU - XI</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
