<?php
require_once 'db.php';

$areas = $pdo->query("
    SELECT a.*, rc.center_name, rc.location as center_location 
    FROM coverage_areas a 
    LEFT JOIN recycling_centers rc ON a.center_id = rc.id
    ORDER BY a.city, a.area_name
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Coverage Areas</title>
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
                <li><a href="areas.php">Areas</a></li>
                <li><a href="recycling.php">Recycling</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main>
        <h1>Our Service Coverage Areas</h1>
        <div class="areas-container">
            <div class="map-section">
                <div class="coverage-map">
                    <h2>Service Coverage</h2>
                    <p>We currently serve the following areas. More areas will be added as our infrastructure grows.</p>
                </div>
            </div>
            
            <div class="areas-list">
                <h2>Covered Locations</h2>
                <div class="areas-grid">
                    <?php foreach($areas as $area): ?>
                    <div class="area-card">
                        <h3><?php echo htmlspecialchars($area['area_name']); ?></h3>
                        <p>City: <?php echo htmlspecialchars($area['city']); ?></p>
                        <p>Pincode: <?php echo $area['pincode']; ?></p>
                        <p>Center: <?php echo htmlspecialchars($area['center_name'] ?? 'Not assigned'); ?></p>
                        <p>Pickup Available: <?php echo $area['pickup_available'] ? '✅ Yes' : '❌ No'; ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>