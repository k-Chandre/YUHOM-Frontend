<?php
// 1. SECURITY KEY (Set this to whatever you want)
$master_key = "install"; 

session_start();
$step = $_GET['step'] ?? 1;
$error = "";

// --- STEP 1: AUTHENTICATION ---
if (isset($_POST['auth_key'])) {
    if ($_POST['auth_key'] === $master_key) {
        $_SESSION['install_authorized'] = true;
        header("Location: install.php?step=2");
        exit;
    } else {
        $error = "Invalid Security Key!";
    }
}

// Redirect unauthorized users back to start
if ($step > 1 && (!isset($_SESSION['install_authorized']) || $_SESSION['install_authorized'] !== true)) {
    header("Location: install.php?step=1");
    exit;
}

// --- STEP 2: DATABASE PROCESSING ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step == 2 && isset($_POST['db_host'])) {
    $host = $_POST['db_host'];
    $user = $_POST['db_user'];
    $pass = $_POST['db_pass'];
    $dbname = $_POST['db_name'];

    try {
        // Connect to MySQL (without DB first)
        $pdo = new PDO("mysql:host=$host", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create Database and Table
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4;");
        $pdo->exec("USE `$dbname`;");
        $pdo->exec("CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        )");

        // Create Admin: admin@example.com / password123
        $hashedPass = password_hash('password123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT IGNORE INTO users (email, password) VALUES (?, ?)");
        $stmt->execute(['admin@example.com', $hashedPass]);

        // CREATE FOLDER AND CONFIG FILE
        $dir = 'includes';
        if (!is_dir($dir)) { mkdir($dir, 0777, true); }

        $configContent = "<?php\n"
                       . "\$conn = new mysqli('$host', '$user', '$pass', '$dbname');\n"
                       . "if (\$conn->connect_error) { die('Connection failed: ' . \$conn->connect_error); }\n"
                       . "?>";
        file_put_contents($dir . '/config.php', $configContent);

        $step = 3; 
    } catch (PDOException $e) {
        $error = "DB Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Framework Installer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body { background: #f4f7f6; }</style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">System Installer</h2>

                    <?php if ($step == 1): ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Installer Security Key</label>
                                <input type="password" name="auth_key" class="form-control" required>
                                <?php if($error): ?><small class="text-danger"><?= $error ?></small><?php endif; ?>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Unlock Installer</button>
                        </form>

                    <?php elseif ($step == 2): ?>
                        <?php if($error): ?><div class="alert alert-danger small"><?= $error ?></div><?php endif; ?>
                        <form method="POST">
                            <div class="mb-3"><label>DB Host</label><input type="text" name="db_host" class="form-control" value="localhost"></div>
                            <div class="mb-3"><label>DB User</label><input type="text" name="db_user" class="form-control" value="root"></div>
                            <div class="mb-3"><label>DB Password</label><input type="password" name="db_pass" class="form-control" placeholder="Leave blank for XAMPP"></div>
                            <div class="mb-3"><label>Database Name</label><input type="text" name="db_name" class="form-control" value="my_admin_db"></div>
                            <button type="submit" class="btn btn-success w-100">Run Installation</button>
                        </form>

                    <?php elseif ($step == 3): ?>
                        <div class="text-center">
                            <div class="alert alert-success">Installation Complete!</div>
                            <p>User: <b>admin@example.com</b><br>Pass: <b>password123</b></p>
                            <a href="login.php" class="btn btn-primary">Go to Login</a>
                            <p class="text-danger mt-3 small">Delete <code>install.php</code> now!</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>