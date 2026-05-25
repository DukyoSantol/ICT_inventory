<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT Equipment Master List 2026</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px 0; }
        .header h1 { font-size: 28px; font-weight: bold; }
        .stats-card { background: white; border-radius: 10px; padding: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="header">
    <div class="container">
        <h1><i class="fas fa-desktop"></i> MINES AND GEOSCIENCES BUREAU - XI</h1>
        <p>ICT Equipment Master List - As of 2026</p>
    </div>
</div>

<div class="container-fluid mt-4">
    <?php
    $db = new PDO('sqlite:' . __DIR__ . '/inventory.db');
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
    if ($search) { $where[] = "(equipment_description LIKE ? OR property_no LIKE ? OR serial_number LIKE ?)"; $params[] = "%$search%"; $params[] = "%$search%"; $params[] = "%$search%"; }
    
    $sql = "SELECT * FROM ict_equipment";
    if ($where) { $sql .= " WHERE " . implode(' AND ', $where); }
    $sql .= " ORDER BY item_number LIMIT 100";
    
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $equipment = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Stats
    $total = $db->query("SELECT COUNT(*) FROM ict_equipment")->fetchColumn();
    $active = $db->query("SELECT COUNT(*) FROM ict_equipment WHERE status = 'Active'")->fetchColumn();
    $locations = $db->query("SELECT DISTINCT location_division FROM ict_equipment ORDER BY location_division")->fetchAll(PDO::FETCH_COLUMN);
    ?>
    
    <!-- Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-card text-center">
                <h3 class="text-primary"><?php echo $total; ?></h3>
                <p>Total Items</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card text-center">
                <h3 class="text-success"><?php echo $active; ?></h3>
                <p>Active Items</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card text-center">
                <h3 class="text-info"><?php echo count($locations); ?></h3>
                <p>Locations</p>
            </div>
        </div>
    </div>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search equipment, property no, serial..." value="<?php echo htmlspecialchars($search); ?>">
                </div>
                <div class="col-md-3">
                    <select name="location" class="form-select">
                        <option value="">All Locations</option>
                        <?php foreach($locations as $loc): ?>
                        <option value="<?php echo htmlspecialchars($loc); ?>" <?php echo $location == $loc ? 'selected' : ''; ?>>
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
        </div>
    </div>
    
    <!-- Table -->
    <div class="card">
        <div class="card-header">
            <h5>ICT Equipment List (<?php echo count($equipment); ?> records shown)</h5>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Item No.</th>
                        <th>Location/Division</th>
                        <th>Property No.</th>
                        <th>Equipment Description</th>
                        <th>Serial No.</th>
                        <th>Acquisition Date</th>
                        <th>Cost</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($equipment as $index => $item): ?>
                    <tr>
                        <td><?php echo $index + 1; ?></td>
                        <td><?php echo $item['item_number']; ?></td>
                        <td><?php echo htmlspecialchars($item['location_division']); ?></td>
                        <td><strong><?php echo htmlspecialchars($item['property_no']); ?></strong></td>
                        <td><?php echo htmlspecialchars($item['equipment_description']); ?></td>
                        <td><?php echo htmlspecialchars($item['serial_number']); ?></td>
                        <td><?php echo $item['acquisition_date']; ?></td>
                        <td class="text-right">₱<?php echo number_format($item['acquisition_cost'], 2); ?></td>
                        <td>
                            <?php 
                            $badge = $item['status'] == 'Active' ? 'success' : ($item['status'] == 'Under Repair' ? 'warning' : 'danger');
                            ?>
                            <span class="badge bg-<?php echo $badge; ?>"><?php echo $item['status']; ?></span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
