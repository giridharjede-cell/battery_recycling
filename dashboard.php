<?php
require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];

// Get user stats
$stmt = $pdo->prepare("SELECT COUNT(*) as total_requests, SUM(weight_kg) as total_weight FROM battery_waste WHERE user_id = ?");
$stmt->execute([$user_id]);
$stats = $stmt->fetch();

// Get recent requests
$stmt = $pdo->prepare("SELECT * FROM battery_waste WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$recent_requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Battery Recycling</title>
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
                <li><a href="areas.php">Areas</a></li>
                <li><a href="wastage.php">Waste Records</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main class="dashboard">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        
        <div class="stats-grid">
            <div class="stat-box">
                <h3>Total Recycling Requests</h3>
                <p class="stat-number"><?php echo $stats['total_requests'] ?? 0; ?></p>
            </div>
            <div class="stat-box">
                <h3>Total Batteries Recycled</h3>
                <p class="stat-number"><?php echo $stats['total_weight'] ?? 0; ?> kg</p>
            </div>
        </div>

        <div class="recent-requests">
            <h2>Recent Recycling Requests</h2>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Battery Type</th>
                        <th>Weight (kg)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($recent_requests as $request): ?>
                    <tr>
                        <td><?php echo date('Y-m-d', strtotime($request['created_at'])); ?></td>
                        <td><?php echo ucfirst($request['battery_type']); ?></td>
                        <td><?php echo $request['weight_kg']; ?></td>
                        <td><span class="status <?php echo $request['status']; ?>"><?php echo ucfirst($request['status']); ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>