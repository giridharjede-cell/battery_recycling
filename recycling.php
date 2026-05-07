<?php
require_once 'db.php';

$message = '';
$centers = $pdo->query("SELECT * FROM recycling_centers")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $battery_type = $_POST['battery_type'];
    $weight_kg = $_POST['weight_kg'];
    $quantity = $_POST['quantity'];
    $pickup_location = $_POST['pickup_location'];
    
    $stmt = $pdo->prepare("INSERT INTO battery_waste (user_id, battery_type, weight_kg, quantity, pickup_location) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$_SESSION['user_id'], $battery_type, $weight_kg, $quantity, $pickup_location])) {
        $message = "Recycling request submitted successfully!";
    } else {
        $message = "Error submitting request.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Recycle Batteries</title>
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
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <li><a href="login.php">Login</a></li>
                <?php else: ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="recycling-page">
        <h1>Submit Battery for Recycling</h1>
        
        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if(!isset($_SESSION['user_id'])): ?>
            <div class="alert alert-warning">Please <a href="login.php">login</a> to submit recycling requests.</div>
        <?php else: ?>
            <div class="recycling-form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label>Battery Type</label>
                        <select name="battery_type" required>
                            <option value="lithium">Lithium-ion</option>
                            <option value="lead_acid">Lead Acid</option>
                            <option value="alkaline">Alkaline</option>
                            <option value="ni_cd">Nickel-Cadmium</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Weight (kg)</label>
                        <input type="number" step="0.01" name="weight_kg" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Quantity</label>
                        <input type="number" name="quantity" value="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Pickup Location</label>
                        <textarea name="pickup_location" rows="3" required></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </form>
            </div>

            <div class="centers-info">
                <h3>Nearby Recycling Centers</h3>
                <div class="centers-grid">
                    <?php foreach($centers as $center): ?>
                    <div class="center-card">
                        <h4><?php echo htmlspecialchars($center['center_name']); ?></h4>
                        <p><?php echo htmlspecialchars($center['location']); ?></p>
                        <p>Capacity: <?php echo $center['capacity']; ?> kg</p>
                        <p>Current Stock: <?php echo $center['current_stock']; ?> kg</p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>