<?php
require_once 'db.php';
session_start();

// Access Control Verification
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$msg = "";
$msg_class = "";

// Admin capabl 1 ACCOUNT ACTION  - Delete
if (isset($_GET['delete_user_id'])) {
    $target_id = intval($_GET['delete_user_id']);
    if ($target_id === intval($_SESSION['user_id'])) {
        $msg = "Error: You cannot delete your own administrative account.";
        $msg_class = "alert-danger";
    } else {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->execute([$target_id]);
        $msg = "Account successfully deleted from the platform database.";
        $msg_class = "alert-success";
    }
}

// 2 VERIFICATION OVERRIDE  - Update Status
if (isset($_GET['toggle_verify_id'])) {
    $target_id = intval($_GET['toggle_verify_id']);
    $stmt = $pdo->prepare("UPDATE users SET is_verified = NOT is_verified WHERE user_id = ? AND role = 'seller'");
    $stmt->execute([$target_id]);
    $msg = "Trader verification status changed successfully.";
    $msg_class = "alert-success";
}

// 3 COMPLAINT change USER DETAILS Administrative Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_update_user'])) {
    $target_id = intval($_POST['target_user_id']);
    $new_name = trim($_POST['new_name']);
    $new_locale = trim($_POST['new_location']);

    if (!empty($new_name) && !empty($new_locale)) {
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, township_location = ? WHERE user_id = ?");
        $stmt->execute([$new_name, $new_locale, $target_id]);
        $msg = "Administrative override: User profile details updated successfully.";
        $msg_class = "alert-success";
    }
}

// 4 PROVISION ACCOUNT ON BEHALF OF CUSTOMER 
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['admin_create_user'])) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $township = trim($_POST['township_location']);
    $role = $_POST['role'];

    if (!empty($full_name) && !empty($email) && !empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, township_location, role, is_verified) VALUES (?, ?, ?, ?, ?, 1)");
            $stmt->execute([$full_name, $email, $hashed_password, $township, $role]);
            $msg = "New account created successfully by administrator.";
            $msg_class = "alert-success";
        } catch (PDOException $e) {
            $msg = "Creation failed: Email already exists.";
            $msg_class = "alert-danger";
        }
    }
}

$stmt = $pdo->query("SELECT user_id, full_name, email, role, township_location, is_verified FROM users ORDER BY role ASC, user_id DESC");
$all_users = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="row mb-4">
    <div class="col">
        <div class="p-4 bg-dark text-white rounded shadow-sm">
            <h1 class="h3 mb-1">iPlug’a Administration & Governance Panel</h1>
            <p class="mb-0 text-muted">Role-Based Access Control and Support Resolution Interface</p>
        </div>
    </div>
</div>

<?php if (!empty($msg)): ?>
    <div class="alert <?= $msg_class ?> alert-dismissible fade show" role="alert">
        <?= $msg ?>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        
        <div class="card shadow-sm border-0 mb-4 bg-white">
            <div class="card-header bg-secondary text-white fw-bold">Update Profile (User Complaint Override)</div>
            <div class="card-body">
                <form action="admin_dashboard.php" method="POST">
                    <input type="hidden" name="admin_update_user" value="1">
                    <div class="mb-2">
                        <label class="small fw-bold text-dark">Select User Account ID</label>
                        <select name="target_user_id" class="form-select form-select-sm">
                            <?php foreach ($all_users as $u): ?>
                                <option value="<?= $u['user_id'] ?>">ID #<?= $u['user_id'] ?> - <?= htmlspecialchars($u['full_name']) ?> (<?= $u['role'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-dark">Corrected Name / Trading Name</label>
                        <input type="text" name="new_name" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-dark">Corrected Location / Township</label>
                        <input type="text" name="new_location" class="form-control form-control-sm" required>
                    </div>
                    <button type="submit" class="btn btn-outline-dark btn-sm w-100 fw-bold">Apply Corrective Action</button>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 bg-white">
            <div class="card-header bg-dark text-white fw-bold">Create a New User Profile</div>
            <div class="card-body">
                <form action="admin_dashboard.php" method="POST">
                    <input type="hidden" name="admin_create_user" value="1">
                    <div class="mb-2">
                        <label class="small fw-bold text-dark">Full Name</label>
                        <input type="text" name="full_name" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-dark">Email Address</label>
                        <input type="email" name="email" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-dark">Password</label>
                        <input type="password" name="password" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="small fw-bold text-dark">Township Location</label>
                        <input type="text" name="township_location" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-dark">Account Type</label>
                        <select name="role" class="form-select form-select-sm">
                            <option value="buyer">Buyer</option>
                            <option value="seller">Seller / Informal Trader</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">Create Verified Profile</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0 bg-white">
            <div class="card-header bg-dark text-white fw-bold">Platform User Registry</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small uppercase font-monospace">
                            <tr>
                                <th class="ps-3">ID</th>
                                <th>User Information</th>
                                <th>Role</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <?php foreach ($all_users as $row): ?>
                                <tr>
                                    <td class="ps-3 text-muted font-monospace">#<?= $row['user_id'] ?></td>
                                    <td>
                                        <div class="fw-bold text-dark"><?= htmlspecialchars($row['full_name']) ?></div>
                                        <div class="text-muted text-xs"><?= htmlspecialchars($row['email']) ?></div>
                                    </td>
                                    <td>
                                        <?php if ($row['role'] == 'admin'): ?>
                                            <span class="badge bg-danger">Admin</span>
                                        <?php elseif ($row['role'] == 'seller'): ?>
                                            <span class="badge bg-primary">Seller</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Buyer</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($row['township_location']) ?></td>
                                    <td>
                                        <?php if ($row['role'] == 'seller'): ?>
                                            <?= $row['is_verified'] ? '<span class="text-success fw-bold">Verified</span>' : '<span class="text-warning fw-bold">Pending</span>' ?>
                                        <?php else: ?>
                                            <span class="text-muted">Active</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end pe-3">
                                        <div class="btn-group btn-group-sm">
                                            <?php if ($row['role'] == 'seller'): ?>
                                                <a href="admin_dashboard.php?toggle_verify_id=<?= $row['user_id'] ?>" class="btn btn-outline-secondary btn-xs">
                                                    <?= $row['is_verified'] ? 'Revoke ID' : 'Verify ID' ?>
                                                </a>
                                            <?php endif; ?>
                                            <a href="admin_dashboard.php?delete_user_id=<?= $row['user_id'] ?>" class="btn btn-outline-danger btn-xs" onclick="return confirm('Are you sure you want to delete this user profile?');">
                                                Delete
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>