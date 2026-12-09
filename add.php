<?php
// add.php - add a new medicine
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
require 'db.php';

$error = "";
$name = $category = $price = $stock = $expiry = $supplier = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $category = trim($_POST['category']);
    $price    = trim($_POST['price']);
    $stock    = trim($_POST['stock']);
    $expiry   = trim($_POST['expiry_date']);
    $supplier = trim($_POST['supplier']);

    // Expiry is optional, but if given it must be a real date (YYYY-MM-DD)
    $dateOk = ($expiry === '') ||
              (($d = DateTime::createFromFormat('Y-m-d', $expiry)) && $d->format('Y-m-d') === $expiry);

    if ($name === '' || $category === '' || $price === '' || $stock === '') {
        $error = "Name, category, price and stock are required.";
    } elseif (!is_numeric($price) || $price < 0) {
        $error = "Price must be a number (0 or more).";
    } elseif (filter_var($stock, FILTER_VALIDATE_INT) === false || $stock < 0) {
        $error = "Stock must be a whole number (0 or more).";
    } elseif (!$dateOk) {
        $error = "Please enter a valid expiry date.";
    } else {
        $price    = (float)$price;
        $stock    = (int)$stock;
        $expiry   = ($expiry === '') ? null : $expiry;
        $supplier = ($supplier === '') ? null : $supplier;

        $stmt = $conn->prepare("INSERT INTO medicines (name,category,price,stock,expiry_date,supplier) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssdiss", $name, $category, $price, $stock, $expiry, $supplier);
        $stmt->execute();

        header("Location: view.php?msg=added");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medicine - Pharmacy Management System</title>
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
        <div class="form-card">
            <h2>Add Medicine</h2>

            <?php if ($error !== ""): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="add.php">
                <label for="name">Medicine Name</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

                <label for="category">Category</label>
                <input type="text" id="category" name="category" list="categories" value="<?php echo htmlspecialchars($category); ?>" required>
                <datalist id="categories">
                    <option value="Painkiller">
                    <option value="Antibiotic">
                    <option value="Antimalarial">
                    <option value="Antihistamine">
                    <option value="Supplement">
                    <option value="Rehydration">
                    <option value="Cold and Cough">
                </datalist>

                <label for="price">Price (UGX)</label>
                <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo htmlspecialchars($price); ?>" required>

                <label for="stock">Stock Quantity</label>
                <input type="number" id="stock" name="stock" min="0" value="<?php echo htmlspecialchars($stock); ?>" required>

                <label for="expiry_date">Expiry Date</label>
                <input type="date" id="expiry_date" name="expiry_date" value="<?php echo htmlspecialchars($expiry); ?>">

                <label for="supplier">Supplier</label>
                <input type="text" id="supplier" name="supplier" value="<?php echo htmlspecialchars($supplier); ?>">

                <button type="submit" class="btn-submit">Save Medicine</button>
            </form>
        </div>
    </div>
</body>
</html>