<?php
// search.php - search medicines by name or category
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require 'db.php';

$q = trim($_GET['q'] ?? '');
$result = null;

if ($q !== '') {
    $like = "%" . $q . "%";
    $stmt = $conn->prepare("SELECT * FROM medicines WHERE name LIKE ? OR category LIKE ? ORDER BY name");
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - Pharmacy Management System</title>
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
        <h2>Search Medicines</h2>

        <form method="GET" action="search.php" class="search-form">
            <input type="text" name="q" placeholder="Search by name or category..." value="<?php echo htmlspecialchars($q); ?>" required>
            <button type="submit" class="btn-submit">Search</button>
        </form>

        <?php if ($result !== null): ?>
            <p class="note"><?php echo $result->num_rows; ?> result(s) for "<?php echo htmlspecialchars($q); ?>"</p>

            <?php if ($result->num_rows > 0): ?>
            <div class="table-wrap">
                <table>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price (UGX)</th>
                        <th>Stock</th>
                        <th>Expiry</th>
                        <th>Supplier</th>
                        <th>Actions</th>
                    </tr>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['category']); ?></td>
                        <td><?php echo number_format($row['price'], 2); ?></td>
                        <td class="<?php echo ($row['stock'] < 10) ? 'low-stock' : ''; ?>"><?php echo $row['stock']; ?></td>
                        <td><?php echo $row['expiry_date'] ? htmlspecialchars($row['expiry_date']) : '-'; ?></td>
                        <td><?php echo htmlspecialchars($row['supplier'] ?? '-'); ?></td>
                        <td>
                            <a class="link-edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="link-delete" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this medicine?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </table>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</body>
</html>