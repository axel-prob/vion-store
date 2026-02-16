<?php
require_once 'auth.php';
adminStartSession();
if (isAdminLoggedIn()) { header('Location: index.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (adminLogin(trim($_POST['email'] ?? ''), $_POST['password'] ?? '')) {
        header('Location: index.php');
        exit;
    }
    $error = 'Invalid email or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — VION</title>
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body style="background:var(--obsidian);min-height:100vh;display:flex;align-items:center;justify-content:center">
<div class="admin-login-card">
    <span class="logo-text" style="display:block;text-align:center;margin-bottom:4px">VI<em style="color:var(--lime-deep);font-style:normal">O</em>N</span>
    <p style="text-align:center;color:var(--mid);font-size:.78rem;letter-spacing:.15em;text-transform:uppercase;margin-bottom:32px">Admin Panel</p>
    <?php if ($error): ?><div style="background:#fee2e2;color:#dc2626;padding:10px 14px;border-radius:4px;font-size:.82rem;margin-bottom:16px;border-left:3px solid #dc2626"><?= $error ?></div><?php endif; ?>
    <form method="POST">
        <div style="margin-bottom:14px">
            <label style="display:block;font-size:.7rem;font-weight:700;letter-spacing:.15em;text-transform:uppercase;color:var(--mid);margin-bottom:7px">Email</label>
            <input type="email" name="email" class="admin-input" placeholder="admin@vionsport.com" required autofocus>
        </div>
        <div style="margin-bottom:24px">
            <label style="display:block;font-size:.7rem;font-weight:700;letter-spacing:.15em;text-transform:uppercase;color:var(--mid);margin-bottom:7px">Password</label>
            <input type="password" name="password" class="admin-input" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Sign In →</button>
    </form>
    <p style="text-align:center;margin-top:20px;font-size:.75rem"><a href="../index.php" style="color:var(--mid)">← Back to Store</a></p>
</div>
</body>
</html>
