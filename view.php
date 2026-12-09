<?php
// view.php - display all medicines
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require 'db.php';

$messages = [
    'added'   => 'Medicine added successfully.',
    'updated' => 'Medicine updated successfully.',
    'deleted' => 'Medicine deleted successfully.'
];
$msg = $_GET['msg'] ?? '';

$result = $conn->query("SELECT * FROM medicines ORDER BY name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medicines - Pharmacy Management System</title>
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
        <h2>All Medicines</h2>

        <?php if (isset($messages[$msg])): ?>
            <div class="alert alert-success"><?php echo $messages[$msg]; ?></div>
        <?php endif; ?>

        <p class="note">Stock below 10 is shown in <span class="low-stock">red</span>.</p>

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
                <?php if ($result->num_rows === 0): ?>
                    <tr><td colspan="8">No medicines yet. <a href="add.php">Add one</a>.</td></tr>
                <?php endif; ?>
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
    </div>
</body>
</html>