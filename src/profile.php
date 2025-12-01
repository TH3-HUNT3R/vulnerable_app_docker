<?php
session_start();
include_once 'config.php';
include_once 'functions.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit();
}

$username = $_GET['username'] ?? '';
if (empty($username)) {
    header('Location: index.php');
    exit();
}

$db = get_db_connection();
$stmt = $db->prepare('SELECT username, email, profile_picture, created_at FROM users WHERE username = :username');
$stmt->execute([':username' => $username]);
$user = $stmt->fetch();

if (!$user) {
    http_response_code(404);
    echo "User not found.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($user['username']); ?>'s Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php">SPM</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="settings.php">Settings</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <div class="card">
        <div class="card-body text-center">
            <img src="<?php echo htmlspecialchars($user['profile_picture'] ?? 'assets/default-avatar.svg'); ?>" alt="Profile Picture" class="img-fluid rounded-circle mb-3" width="200">
            <h1><?php echo htmlspecialchars($user['username']); ?></h1>
            <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>
            <p>Member since: <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
        </div>
    </div>
</div>

</body>
</html>