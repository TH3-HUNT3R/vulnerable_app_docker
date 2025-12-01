<?php
session_start();
include_once 'config.php';
include_once 'functions.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit();
}

$db = get_db_connection();
$stmt = $db->prepare('SELECT * FROM users WHERE id = :id');
$stmt->execute([':id' => $_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Secure Profile Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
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
                <li class="nav-item">
                    <a class="nav-link" href="profile.php?username=<?php echo htmlspecialchars($user['username']); ?>">My Profile</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="settings.php">Settings</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <img src="<?php echo htmlspecialchars($user['profile_picture'] ?? 'assets/default-avatar.svg'); ?>" alt="Profile Picture" class="img-fluid rounded-circle mb-3" width="150">
                    <h4><?php echo htmlspecialchars($user['username']); ?></h4>
                    <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Profile Settings</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Training Notice:</strong> The file upload functionality below is intentionally vulnerable to XXE attacks.
                    </div>
                    <form id="upload-form" action="upload.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="profile_picture" class="form-label">Update Profile Picture</label>
                            <input class="form-control" type="file" id="profile_picture" name="profile_picture" accept=".svg,.jpg,.png" required>
                            <small class="text-muted">
                                Accepted formats: SVG, JPG, PNG (Max size: 2MB).
                                <span class="badge bg-info">SVG Recommended for Quality</span>
                            </small>
                        </div>
                        <button type="submit" class="btn btn-primary">Upload Picture</button>
                    </form>
                    <div id="upload-status" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/upload.js"></script>
</body>
</html>