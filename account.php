<?php
$pageTitle = 'My Account';
$pageDescription = 'Manage your VION account, orders and profile.';
require_once 'includes/functions.php';
startSession();

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action === 'login') {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($email && $password) {
            $db = getDB();
            $stmt = $db->prepare("SELECT * FROM customers WHERE email = ? AND is_active = 1");
            $stmt->execute([$email]);
            $customer = $stmt->fetch();
            if ($customer && password_verify($password, $customer['password_hash'])) {
                $_SESSION['customer_id'] = $customer['id'];
                $_SESSION['customer_name'] = $customer['first_name'] . ' ' . $customer['last_name'];
                $_SESSION['customer_email'] = $customer['email'];
                // Update last login
                $db->prepare("UPDATE customers SET last_login = NOW() WHERE id = ?")->execute([$customer['id']]);
                header('Location: account.php');
                exit;
            } else {
                $loginError = 'Invalid email or password.';
            }
        }
    }

    if ($action === 'register') {
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (!$firstName || !$lastName || !$email || !$password) {
            $regError = 'Please fill in all required fields.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $regError = 'Please enter a valid email address.';
        } elseif (strlen($password) < 8) {
            $regError = 'Password must be at least 8 characters.';
        } elseif ($password !== $confirmPassword) {
            $regError = 'Passwords do not match.';
        } else {
            $db = getDB();
            $check = $db->prepare("SELECT id FROM customers WHERE email = ?");
            $check->execute([$email]);
            if ($check->fetch()) {
                $regError = 'An account with this email already exists.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $db->prepare("INSERT INTO customers (first_name, last_name, email, phone, password_hash) VALUES (?,?,?,?,?)");
                $stmt->execute([$firstName, $lastName, $email, $phone, $hash]);
                $newId = $db->lastInsertId();
                $_SESSION['customer_id'] = $newId;
                $_SESSION['customer_name'] = $firstName . ' ' . $lastName;
                $_SESSION['customer_email'] = $email;
                header('Location: account.php?welcome=1');
                exit;
            }
        }
    }

    if ($action === 'update_profile') {
        if (!isset($_SESSION['customer_id'])) { header('Location: account.php'); exit; }
        $db = getDB();
        $stmt = $db->prepare("UPDATE customers SET first_name=?, last_name=?, phone=?, city=?, address_line1=? WHERE id=?");
        $stmt->execute([
            trim($_POST['first_name'] ?? ''),
            trim($_POST['last_name'] ?? ''),
            trim($_POST['phone'] ?? ''),
            trim($_POST['city'] ?? ''),
            trim($_POST['address_line1'] ?? ''),
            $_SESSION['customer_id']
        ]);
        $_SESSION['customer_name'] = trim($_POST['first_name']) . ' ' . trim($_POST['last_name']);
        $profileSuccess = 'Profile updated successfully!';
    }

    if ($action === 'change_password') {
        if (!isset($_SESSION['customer_id'])) { header('Location: account.php'); exit; }
        $db = getDB();
        $stmt = $db->prepare("SELECT password_hash FROM customers WHERE id=?");
        $stmt->execute([$_SESSION['customer_id']]);
        $row = $stmt->fetch();
        if (!password_verify($_POST['current_password'] ?? '', $row['password_hash'])) {
            $pwError = 'Current password is incorrect.';
        } elseif (strlen($_POST['new_password'] ?? '') < 8) {
            $pwError = 'New password must be at least 8 characters.';
        } elseif ($_POST['new_password'] !== $_POST['confirm_password']) {
            $pwError = 'New passwords do not match.';
        } else {
            $hash = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
            $db->prepare("UPDATE customers SET password_hash=? WHERE id=?")->execute([$hash, $_SESSION['customer_id']]);
            $pwSuccess = 'Password changed successfully!';
        }
    }

    if ($action === 'logout') {
        session_destroy();
        header('Location: account.php');
        exit;
    }
}

$isLoggedIn = isset($_SESSION['customer_id']);
$customer = null;
$orders = [];
$activeTab = $_GET['tab'] ?? 'orders';

if ($isLoggedIn) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM customers WHERE id = ?");
    $stmt->execute([$_SESSION['customer_id']]);
    $customer = $stmt->fetch();

    // Get orders
    $oStmt = $db->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC");
    $oStmt->execute([$_SESSION['customer_id']]);
    $orders = $oStmt->fetchAll();
}

require_once 'includes/header.php';
?>

<style>
.account-page { background: var(--off-white); padding: 40px 0 60px; min-height: 70vh; }
.account-tabs { display: flex; gap: 4px; margin-bottom: 20px; }
.account-tab { padding: 10px 20px; border-radius: var(--radius); font-size: .75rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; background: var(--white); color: var(--mid); cursor: pointer; transition: all var(--transition); border: 1px solid var(--border-light); text-decoration: none; }
.account-tab.active { background: var(--obsidian); color: var(--lime); border-color: var(--obsidian); }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-group { margin-bottom: 18px; }
.form-group label { display: block; font-size: .75rem; font-weight: 600; letter-spacing: .1em; text-transform: uppercase; color: var(--mid); margin-bottom: 7px; }
.form-control { width: 100%; padding: 11px 14px; border: 1px solid var(--border-light); border-radius: var(--radius); font-size: .88rem; color: var(--obsidian); outline: none; transition: border-color var(--transition); background: var(--white); font-family: var(--font-body); }
.form-control:focus { border-color: var(--lime-deep); }
.alert { padding: 12px 16px; border-radius: var(--radius); font-size: .85rem; margin-bottom: 20px; }
.alert-success { background: #dcfce7; color: #166534; border-left: 4px solid #22c55e; }
.alert-error { background: #fee2e2; color: #dc2626; border-left: 4px solid #ef4444; }
.empty-orders { text-align: center; padding: 60px 20px; color: var(--mid); }
.empty-orders i { font-size: 3rem; opacity: .3; display: block; margin-bottom: 16px; }
.order-item-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: var(--radius); background: var(--off-white); }
.auth-card { max-width: 480px; margin: 60px auto; background: var(--white); border-radius: var(--radius-lg); box-shadow: var(--shadow-lg); overflow: hidden; }
.auth-tabs { display: flex; border-bottom: 1px solid var(--border-light); }
.auth-tab-btn { flex: 1; padding: 16px; text-align: center; font-size: .75rem; font-weight: 700; letter-spacing: .15em; text-transform: uppercase; cursor: pointer; border: none; background: none; color: var(--mid); transition: all var(--transition); border-bottom: 3px solid transparent; margin-bottom: -1px; }
.auth-tab-btn.active { color: var(--obsidian); border-bottom-color: var(--lime); }
.auth-body { padding: 36px; }
.auth-footer { padding: 20px 36px; background: var(--off-white); border-top: 1px solid var(--border-light); text-align: center; font-size: .82rem; color: var(--mid); }
.auth-switch { color: var(--lime-deep); font-weight: 600; cursor: pointer; text-decoration: underline; }
</style>

<div class="account-page">
<div class="container">

<?php if (!$isLoggedIn): ?>
    <?php if (isset($_GET['welcome'])): ?>
    <div style="background:var(--lime);color:var(--black);padding:14px 20px;border-radius:var(--radius-md);margin-bottom:24px;font-weight:600;text-align:center;max-width:480px;margin:0 auto 24px;">
        🎉 Welcome to VION! Your account has been created.
    </div>
    <?php endif; ?>
    <!-- Auth Card -->
    <div class="auth-card">
        <div class="auth-tabs">
            <button class="auth-tab-btn active" onclick="switchTab('login', this)">Sign In</button>
            <button class="auth-tab-btn" onclick="switchTab('register', this)">Create Account</button>
        </div>

        <!-- Login -->
        <div id="tab-login" class="auth-body">
            <?php if (isset($loginError)): ?><div class="alert alert-error"><?= $loginError ?></div><?php endif; ?>
            <form method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-dark btn-block" style="margin-top:8px">Sign In →</button>
            </form>
        </div>

        <!-- Register -->
        <div id="tab-register" class="auth-body" style="display:none">
            <?php if (isset($regError)): ?><div class="alert alert-error"><?= $regError ?></div><?php endif; ?>
            <form method="POST">
                <input type="hidden" name="action" value="register">
                <div class="form-row">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" class="form-control" placeholder="Naledi" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" class="form-control" placeholder="Mwansa" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Email Address *</label>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" name="phone" class="form-control" placeholder="+260 97...">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password * (min 8 chars)</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password *</label>
                        <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Create Account →</button>
                <p style="font-size:.72rem;color:var(--mid);margin-top:12px;text-align:center;">By creating an account, you agree to our Terms of Use and Privacy Policy.</p>
            </form>
        </div>
    </div>

<?php else: ?>
    <!-- Logged In Account Dashboard -->
    <?php $initials = strtoupper(substr($customer['first_name'],0,1) . substr($customer['last_name'],0,1)); ?>
    <div class="account-layout">
        <!-- Sidebar -->
        <aside class="account-sidebar">
            <div class="account-sidebar__user">
                <div class="account-avatar"><?= $initials ?></div>
                <h3><?= sanitize($customer['first_name'] . ' ' . $customer['last_name']) ?></h3>
                <p><?= sanitize($customer['email']) ?></p>
                <p style="margin-top:6px;font-size:.7rem;color:var(--mid)">Member since <?= date('M Y', strtotime($customer['created_at'])) ?></p>
            </div>
            <nav class="account-nav">
                <a href="?tab=orders" class="account-nav-link <?= $activeTab==='orders'?'active':'' ?>"><i class="fas fa-box-open"></i> My Orders</a>
                <a href="?tab=profile" class="account-nav-link <?= $activeTab==='profile'?'active':'' ?>"><i class="fas fa-user-edit"></i> Edit Profile</a>
                <a href="?tab=address" class="account-nav-link <?= $activeTab==='address'?'active':'' ?>"><i class="fas fa-map-marker-alt"></i> Addresses</a>
                <a href="?tab=password" class="account-nav-link <?= $activeTab==='password'?'active':'' ?>"><i class="fas fa-lock"></i> Change Password</a>
                <form method="POST" style="margin:0">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="account-nav-link" style="width:100%;text-align:left;border:none;background:none;cursor:pointer;color:#ef4444"><i class="fas fa-sign-out-alt" style="color:#ef4444"></i> Sign Out</button>
                </form>
            </nav>
        </aside>

        <!-- Content -->
        <div class="account-content">
            <?php if ($activeTab === 'orders'): ?>
            <div class="account-card">
                <h2><i class="fas fa-box-open" style="font-size:1.2rem;color:var(--lime-deep);margin-right:8px"></i>My Orders</h2>
                <?php if (empty($orders)): ?>
                <div class="empty-orders">
                    <i class="fas fa-shopping-bag"></i>
                    <p style="font-size:1rem;font-weight:600;margin-bottom:8px">No orders yet</p>
                    <p>Start shopping and your orders will appear here.</p>
                    <a href="shop.php" class="btn btn-primary" style="margin-top:20px">Shop Now →</a>
                </div>
                <?php else: ?>
                <div style="overflow-x:auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Payment</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($orders as $order): ?>
                        <?php
                        $db2 = getDB();
                        $items = $db2->prepare("SELECT COUNT(*) as cnt FROM order_items WHERE order_id=?");
                        $items->execute([$order['id']]);
                        $itemCount = $items->fetch()['cnt'];
                        ?>
                        <tr>
                            <td><strong style="color:var(--lime-deep)">#<?= $order['order_number'] ?></strong></td>
                            <td style="color:var(--mid);font-size:.8rem"><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                            <td><?= $itemCount ?> item<?= $itemCount!=1?'s':'' ?></td>
                            <td><strong><?= formatPrice($order['total_amount']) ?></strong></td>
                            <td><span class="status-badge <?= $order['payment_status'] ?>"><?= ucfirst($order['payment_status']) ?></span></td>
                            <td><span class="status-badge <?= $order['order_status'] ?>"><?= ucfirst($order['order_status']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                </div>
                <?php endif; ?>
            </div>

            <?php elseif ($activeTab === 'profile'): ?>
            <div class="account-card">
                <h2><i class="fas fa-user-edit" style="font-size:1.2rem;color:var(--lime-deep);margin-right:8px"></i>Edit Profile</h2>
                <?php if (isset($profileSuccess)): ?><div class="alert alert-success"><?= $profileSuccess ?></div><?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="form-row">
                        <div class="form-group">
                            <label>First Name</label>
                            <input type="text" name="first_name" class="form-control" value="<?= sanitize($customer['first_name']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <input type="text" name="last_name" class="form-control" value="<?= sanitize($customer['last_name']) ?>" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" class="form-control" value="<?= sanitize($customer['email']) ?>" disabled style="background:#f9fafb;cursor:not-allowed">
                        <small style="color:var(--mid);font-size:.72rem">Email cannot be changed. Contact support if needed.</small>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" class="form-control" value="<?= sanitize($customer['phone'] ?? '') ?>">
                    </div>
                    <button type="submit" class="btn btn-dark">Save Changes →</button>
                </form>
            </div>

            <?php elseif ($activeTab === 'address'): ?>
            <div class="account-card">
                <h2><i class="fas fa-map-marker-alt" style="font-size:1.2rem;color:var(--lime-deep);margin-right:8px"></i>Delivery Address</h2>
                <?php if (isset($profileSuccess)): ?><div class="alert alert-success"><?= $profileSuccess ?></div><?php endif; ?>
                <form method="POST">
                    <input type="hidden" name="action" value="update_profile">
                    <div class="form-group">
                        <label>Address Line 1</label>
                        <input type="text" name="address_line1" class="form-control" value="<?= sanitize($customer['address_line1'] ?? '') ?>" placeholder="House/flat number and street">
                    </div>
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" class="form-control" value="<?= sanitize($customer['city'] ?? '') ?>" placeholder="Lusaka">
                    </div>
                    <div class="form-group">
                        <label>Country</label>
                        <input type="text" class="form-control" value="Zambia" disabled style="background:#f9fafb">
                    </div>
                    <input type="hidden" name="first_name" value="<?= sanitize($customer['first_name']) ?>">
                    <input type="hidden" name="last_name" value="<?= sanitize($customer['last_name']) ?>">
                    <input type="hidden" name="phone" value="<?= sanitize($customer['phone'] ?? '') ?>">
                    <button type="submit" class="btn btn-dark">Save Address →</button>
                </form>
            </div>

            <?php elseif ($activeTab === 'password'): ?>
            <div class="account-card">
                <h2><i class="fas fa-lock" style="font-size:1.2rem;color:var(--lime-deep);margin-right:8px"></i>Change Password</h2>
                <?php if (isset($pwError)): ?><div class="alert alert-error"><?= $pwError ?></div><?php endif; ?>
                <?php if (isset($pwSuccess)): ?><div class="alert alert-success"><?= $pwSuccess ?></div><?php endif; ?>
                <form method="POST" style="max-width:400px">
                    <input type="hidden" name="action" value="change_password">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>New Password (min 8 characters)</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-dark">Update Password →</button>
                </form>
            </div>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

</div>
</div>

<script>
function switchTab(tab, el) {
    document.querySelectorAll('.auth-tab-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('tab-login').style.display = tab === 'login' ? 'block' : 'none';
    document.getElementById('tab-register').style.display = tab === 'register' ? 'block' : 'none';
}
</script>

<?php require_once 'includes/footer.php'; ?>
