<?php
// login.php - authenticate a pharmacist
session_start();
require 'db.php';

// If already logged in, go straight to the dashboard
if (isset($_SESSION['user_id'])) { header("Location: home.php"); exit; }

$error = "";
$success = "";
$email = "";

if (isset($_GET['registered'])) {
    $success = "Registration successful. Please log in.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if ($email === '' || $password === '') {
        $error = "Email and password are required.";
    } else { 
        $stmt = $conn->prepare("SELECT id,name,password FROM users WHERE email=?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name']    = $user['name'];
            header("Location: home.php"); exit;
        } else {
            $error = "Wrong email or password.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pharmacy Management System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
    <div class="auth-box">
        <h2>Pharmacist Login</h2>
        <p class="subtitle">Pharmacy Management System</p>

        <?php if ($success !== ""): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>

            <button type="submit" class="btn-submit">Login</button>
        </form>

        <p class="switch-link">No account yet? <a href="register.php">Register</a></p>
    </div>
</body>
</html>