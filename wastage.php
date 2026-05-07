<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch waste records
$stmt = $pdo->prepare("SELECT * FROM battery_waste WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$waste_records = $stmt->fetchAll();

// Calculate total waste
$stmt = $pdo->prepare("SELECT SUM(weight_kg) as total_weight, COUNT(*) as total_count FROM battery_waste WHERE user_id = ?");
$stmt->execute([$user_id]);
$totals = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Waste Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">
                <h1>♻️ Battery Recycling</h1>
            </div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="recycling.php">Recycle</a></li>
                <li><a href="wastage.php">Waste Records</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <h1>My Battery Waste Records</h1>
        
        <div class="waste-summary">
            <div class="summary-card">
                <h3>Total Batteries Recycled</h3>
                <p><?php echo $totals['total_count'] ?? 0; ?> items</p>
            </div>
            <div class="summary-card">
                <h3>Total Weight</h3>
                <p><?php echo number_format($totals['total_weight'] ?? 0, 2); ?> kg</p>
            </div>
            <div class="summary-card">
                <h3>Environmental Impact</h3>
                <p>Prevented <?php echo (($totals['total_weight'] ?? 0) * 0.5); ?> kg of toxic waste</p>
            </div>
        </div>

        <div class="waste-table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Battery Type</th>
                        <th>Weight (kg)</th>
                        <th>Quantity</th>
                        <th>Pickup Location</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($waste_records as $record): ?>
                    <tr>
                        <td><?php echo date('Y-m-d', strtotime($record['created_at'])); ?></td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $record['battery_type'])); ?></td>
                        <td><?php echo number_format($record['weight_kg'], 2); ?></td>
                        <td><?php echo $record['quantity']; ?></td>
                        <td><?php echo htmlspecialchars(substr($record['pickup_location'], 0, 50)) . '...'; ?></td>
                        <td><span class="status <?php echo $record['status']; ?>"><?php echo ucfirst($record['status']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>