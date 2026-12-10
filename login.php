<?php
require_once "session.php";
require_once "db.php";

if (is_logged_in()) {
    header("Location: dashboard.php");
    exit;
}

$msg = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = mysqli_real_escape_string($conn, trim($_POST["username"] ?? ""));
    $password = $_POST["password"] ?? "";
    $sql = "SELECT id, password FROM admins WHERE username='$username'";
    $res = mysqli_query($conn, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        if (password_verify($password, $row['password'])) {
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['admin_user'] = $username;
            header("Location: dashboard.php");
            exit;
        } else {
            $msg = "Invalid credentials.";
        }
    } else {
        $msg = "Invalid credentials.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - DUHIGURE MU MIRYANGO Application</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="page-wrapper">
    <main class="login-wrap">
        <div class="login-card">
            <h1 class="login-title">Administrator Login</h1>
            <p class="login-subtitle">DUHIGURE MU MIRYANGO Application<br>Authorized administrators only</p>

            <?php if ($msg !== ""): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($msg); ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input type="text" id="username" name="username" class="form-control" required autocomplete="username" placeholder="Enter username">
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password" placeholder="Enter password">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Sign In</button>
            </form>

            <div class="login-footer">
                
            </div>
            <p class="login-back"><a href="index.php">Back to Home</a></p>
        </div>
    </main>
    <footer class="app-footer">
        <div class="footer-bottom-inner">
            <span>DUHIGURE MU MIRYANGO Application — Gatunda Sector</span>
            <span class="footer-credit">Designed by_ 25RP00721</span>
        </div>
    </footer>
</div>
</body>
</html>
