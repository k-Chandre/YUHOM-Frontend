<?php
session_start();

// Basic login logic (you will connect this to your database later)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // For now, any submission will log you in to test the dashboard
    $_SESSION['logged_in'] = true;
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - YUHOM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .login-card {
            max-width: 400px;
            width: 100%;
            border-radius: 12px;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow border-0 login-card p-4 p-md-5">
        
        <div class="text-center mb-4">
            <img src="Resources/Yuhom.png" alt="YUHOM Logo" class="img-fluid mb-3" style="max-height: 90px; object-fit: contain;">
            <h4 class="fw-bold text-primary mb-0">System Access</h4>
            <p class="text-muted small">Please sign in to continue</p>
        </div>

        <form method="POST" action="login.php">
            <div class="mb-3">
                <label for="email" class="form-label text-muted small fw-bold">Email Address</label>
                <div class="input-group text-muted">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-envelope"></i></span>
                    <input type="email" class="form-control border-start-0" id="email" name="email" required placeholder="admin@example.com">
                </div>
            </div>
            
            <div class="mb-4">
                <label for="password" class="form-label text-muted small fw-bold">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control border-start-0" id="password" name="password" required placeholder="••••••••">
                </div>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary py-2 shadow-sm fw-bold">Sign In</button>
            </div>
        </form>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>