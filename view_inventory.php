<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ICT Equipment Inventory</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f0f0f0; }
        .header { background: #4a6fa5; color: white; padding: 20px; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
        th { background: #333; color: white; padding: 10px; }
        td { padding: 8px; border-bottom: 1px solid #ddd; }
        .badge { padding: 3px 8px; border-radius: 3px; color: white; font-size: 12px; }
        .active { background: #28a745; }
        .inactive { background: #6c757d; }
        .stats { display: flex; gap: 20px; margin: 20px 0; }
        .stat-card { background: white; padding: 20px; border-radius: 5px; flex: 1; text-align: center; }
    </style>
</head>
<body>

<div class="header">
    <h1>MINES AND GEOSCIENCES BUREAU - XI</h1>
    <p>ICT Equipment Master List - 2026</p>
</div>

<?php
$db = new PDO('sqlite:' . __DIR__ . '/inventory.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$total = $db->query("SELECT COUNT(*) FROM ict_equipment")->fetchColumn();
$active = $db->query("SELECT COUNT(*) FROM ict_equipment WHERE status='Active'")->fetchColumn();
?>

<div class="stats">
    <div class="stat-card">
        <h2><?php echo $total; ?></h2>
        <p>Total Items</p>
    </div>
    <div class="stat-card">
        <h2><?php echo $active; ?></h2>
        <p>Active Items</p>
    </div>
</div>

<table>
    <tr>
        <th>#</th>
        <th>Item No.</th>
        <th>Location</th>
        <th>Property No.</th>
        <th>Description</th>
        <th>Serial</th>
        <th>Date</th>
        <th>Cost</th>
        <th>Status</th>
    </tr>
    <?php
    $stmt = $db->query("SELECT * FROM ict_equipment ORDER BY item_number LIMIT 50");
    $count = 0;
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $count++;
        $badgeClass = $row['status'] == 'Active' ? 'active' : 'inactive';
        echo "<tr>";
        echo "<td>" . $count . "</td>";
        echo "<td>" . htmlspecialchars($row['item_number']) . "</td>";
        echo "<td>" . htmlspecialchars($row['location_division']) . "</td>";
        echo "<td><strong>" . htmlspecialchars($row['property_no']) . "</strong></td>";
        echo "<td>" . htmlspecialchars($row['equipment_description']) . "</td>";
        echo "<td>" . htmlspecialchars($row['serial_number']) . "</td>";
        echo "<td>" . ($row['acquisition_date'] ?: '-') . "</td>";
        echo "<td>₱" . number_format($row['acquisition_cost'], 2) . "</td>";
        echo "<td><span class='badge " . $badgeClass . "'>" . htmlspecialchars($row['status']) . "</span></td>";
        echo "</tr>";
    }
    ?>
</table>

<p style="margin-top: 20px; color: #666;">Showing <?php echo $count; ?> of <?php echo $total; ?> items</p>

</body>
</html>
