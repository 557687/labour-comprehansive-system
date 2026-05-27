<?php
session_start();

$user = [
    'username' => 'admin',
    'password' => password_hash('oldpassword', PASSWORD_DEFAULT)
];

$message = '';
$alertType = 'danger';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    
    if (!password_verify($current, $user['password'])) {
        $message = 'Current password is incorrect.';
    } elseif ($new !== $confirm) {
        $message = 'New passwords do not match.';
    } elseif (strlen($new) < 6) {
        $message = 'New password must be at least 6 characters.';
    } else {
        // Here you would update the password in your database
        // Example: $user['password'] = password_hash($new, PASSWORD_DEFAULT);
        $message = 'Password changed successfully!';
        $alertType = 'success';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            margin-top: 60px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
    </style>
</head> 
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Change Password</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($message): ?>
                            <div class="alert alert-<?php echo $alertType; ?> alert-dismissible fade show" role="alert">
                                <?php echo htmlspecialchars($message); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        <form method="post" action="">
                            <div class="mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Change Password</button>
                        </form>
                    </div>
                </div>
                <p class="text-center mt-3 text-muted">&copy; <?php echo date('Y'); ?> LCS</p>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>