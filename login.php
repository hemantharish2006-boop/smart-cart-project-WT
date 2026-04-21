<?php 
require_once 'db/config.php';
require_once 'db/functions.php';

if (isLoggedIn()) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        // Optional: Set cookie if "Remember Me" was checked (simplified)
        if (isset($_POST['remember'])) {
            setcookie('user_login', $username, time() + (86400 * 30), "/"); 
        }
        
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SmartCart</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
    <div class="auth-container">
        <div style="text-align: center; margin-bottom: 2rem;">
            <a href="index.php" class="logo" style="justify-content: center; font-size: 2rem;">SmartCart</a>
            <p style="color: var(--text-light);">Welcome back! Please login.</p>
        </div>

        <?php if (isset($_GET['registered'])): ?>
            <div style="background: #dcfce7; color: #15803d; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem;">
                Registration successful! You can now log in.
            </div>
        <?php endif; ?>

        <?php if (isset($error)): ?>
            <div style="background: #fee2e2; color: #ef4444; padding: 0.75rem; border-radius: 0.5rem; margin-bottom: 1rem; font-size: 0.875rem;">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="auth-form">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required value="<?php echo isset($_COOKIE['user_login']) ? h($_COOKIE['user_login']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group" style="display: flex; align-items: center; gap: 0.5rem;">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember" style="margin-bottom: 0; font-weight: 500;">Remember me</label>
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; margin-top: 1rem;">
                Log In
            </button>
        </form>

        <p style="text-align: center; margin-top: 1.5rem; font-size: 0.875rem; color: var(--text-light);">
            Don't have an account? <a href="register.php" style="color: var(--primary); font-weight: 600;">Sign up</a>
        </p>
    </div>
    <script src="js/script.js"></script>
</body>
</html>
