<?php
require_once 'config/db.php';

// Force create the admin user if they don't exist, OR update password if they do.
$username = 'admin';
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    // Check if user exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user) {
        $update = $pdo->prepare("UPDATE users SET password_hash = ? WHERE username = ?");
        $update->execute([$hash, $username]);
        echo "<b>Success!</b> Password for user 'admin' has been reset to: <b>admin123</b><br>";
    } else {
        $insert = $pdo->prepare("INSERT INTO users (shop_id, username, password_hash, role) VALUES (?, ?, ?, 'admin')");
        $insert->execute([1, $username, $hash]);
        echo "<b>Success!</b> Admin user created with password: <b>admin123</b><br>";
    }

    echo "Wait 3 seconds... redirecting to login.";
    header("refresh:3;url=admin/login.php");
} catch (Exception $e) {
    echo "<b>Error:</b> " . $e->getMessage();
}
?>