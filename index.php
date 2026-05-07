<?php
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Battery Recycling System</title>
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
                <li><a href="areas.php">Coverage Areas</a></li>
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
        <section class="hero">
            <h1>Limited Battery Recycling Infrastructure</h1>
            <p>Together, we can build a sustainable future by recycling batteries properly</p>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-primary">Get Started</a>
                <a href="recycling.php" class="btn btn-secondary">Recycle Now</a>
            </div>
        </section>

        <section class="stats">
            <h2>Why Recycle Batteries?</h2>
            <div class="stat-grid">
                <div class="stat-card">
                    <h3>🌍 Environmental Impact</h3>
                    <p>Prevents toxic chemicals from entering landfills and water systems</p>
                </div>
                <div class="stat-card">
                    <h3>⚡ Resource Conservation</h3>
                    <p>Recovers valuable materials like lithium, cobalt, and nickel</p>
                </div>
                <div class="stat-card">
                    <h3>🏭 Limited Infrastructure</h3>
                    <p>We're building recycling capacity - every battery counts!</p>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 Battery Recycling System. All rights reserved.</p>
    </footer>
</body>
</html>