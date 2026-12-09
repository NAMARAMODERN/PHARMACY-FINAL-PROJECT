<?php
// home.php - dashboard
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require 'db.php';

// Total number of medicines
$totalResult = $conn->query("SELECT COUNT(*) AS total FROM medicines");
$total = $totalResult->fetch_assoc()['total'];

// Medicines with low stock (below 10)
$lowResult = $conn->query("SELECT id, name, category, stock FROM medicines WHERE stock < 10 ORDER BY stock ASC");
$lowCount = $lowResult->num_rows;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Pharmacy Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <span class="brand">Pharmacy Management System</span>
        <div class="nav-links">
            <a href="home.php">Home</a>
            <a href="add.php">Add Medicine</a>
            <a href="view.php">View Medicines</a>
            <a href="search.php">Search</a>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <h2>Welcome, MODERN RAY MEDIC PHARMACY</h2>
        <p class="subtitle">Here is a quick summary of your pharmacy stock.</p>

        <div class="stats">
            <div class="stat-card">
                <span class="stat-number"><?php echo $total; ?></span>
                <span class="stat-label">Total Medicines</span>
            </div>
            <div class="stat-card stat-warning">
                <span class="stat-number"><?php echo $lowCount; ?></span>
                <span class="stat-label">Low Stock (below 10)</span>
            </div>
        </div>

        <h3>Medicines to Restock</h3>
        <?php if ($lowCount === 0): ?>
            <p>All medicines are well stocked.</p>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Stock</th>
                        <th>Action</th>
                    </tr>
                    <?php while ($row = $lowResult->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td class="low-stock"><?php echo $row['stock']; ?></td>
                        <td><a class="link-edit" href="edit.php?id=<?php echo $row['id']; ?>">Update Stock</a></td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>