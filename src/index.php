<?php
session_start();
include_once 'functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Secure Profile Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">SPM</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <?php if (is_logged_in()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="settings.php">Settings</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="jumbotron">
        <h1 class="display-4">Secure Profile Manager</h1>
        <p class="lead">The most secure way to manage your online profiles. Built with cutting-edge technology to protect your data.</p>
        <hr class="my-4">
        <p>This is a training environment. Do not use real credentials.</p>
        <div class="alert alert-danger" role="alert">
            <strong>Warning!</strong> This application is intentionally vulnerable for security training purposes.
        </div>
        <a class="btn btn-primary btn-lg" href="<?php echo is_logged_in() ? 'settings.php' : 'register.php'; ?>" role="button">
            <?php echo is_logged_in() ? 'Go to Dashboard' : 'Get Started'; ?>
        </a>
    </div>
</div>

<footer class="footer bg-dark text-white text-center py-3 mt-5">
    <div class="container">
        <p>&copy; 2025 Secure Profile Manager. All Rights Reserved.</p>
        <p class="text-warning">TRAINING ENVIRONMENT - NOT FOR PRODUCTION USE</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>