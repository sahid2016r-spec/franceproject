<?php
require __DIR__ . '/../includes/config.php';
if (!empty($_SESSION['admin_logged_in'])) {header('Location: dashboard.php'); exit;}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (ADMIN_PASSWORD !== '' && hash_equals(ADMIN_PASSWORD, (string)($_POST['password'] ?? ''))) {
        session_regenerate_id(true);
        $_SESSION['admin_logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Incorrect password.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin login | DISNEYLUXE PARIS TRANSFERS</title><link rel="icon" type="image/png" href="../assets/images/disneyluxe-paris-transfers.png"><link rel="stylesheet" href="../assets/css/admin.css?v=3"></head><body class="login-page">
<div class="login-glow one"></div><div class="login-glow two"></div>
<form class="login-card" method="post"><div class="login-logo"><img src="../assets/images/disneyluxe-paris-transfers.png" width="120" alt="DISNEYLUXE PARIS TRANSFERS"></div><p class="login-kicker">Operations portal</p><h1>Welcome back</h1><p>Sign in to manage transfers, alerts and customer reminders.</p><?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Password<input type="password" name="password" required autofocus autocomplete="current-password"></label><button type="submit">Open dashboard <span>→</span></button><a href="../index.php">← Back to website</a></form>
</body></html>
