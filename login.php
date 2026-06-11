<?php
require_once 'db.php';
session_start();
$msg = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['township'] = $user['township_location'];

            if ($user['role'] == 'admin') {
                header("Location: admin_dashboard.php");
            } elseif ($user['role'] == 'seller') {
                header("Location: seller_dashboard.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $msg = "Invalid email or password.";
        }
    } else {
        $msg = "Please fill in all fields.";
    }
}
require_once 'header.php';
?>

<div class="row justify-content-center mt-5">
    <!-- Adjusted grid column sizing  -->
    <div class="col-md-6 col-lg-5">
        
        <div class="p-5 rounded-0 border bg-white" style="border-color: #cbdcd1 !important; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
            <h2 class="mb-4 text-center fw-bold text-dark" style="font-family: 'Playfair Display', Georgia, serif;">Login to iPlug’a</h2>
            
            <?php if (!empty($msg)): ?>
                <div class="alert alert-danger rounded-0 small"><?= $msg ?></div>
            <?php endif; ?>
            
            <form action="login.php" method="POST">
                <div class="mb-3">
                    <label class="small text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Email Address</label>
                    <input type="email" name="email" class="form-control rounded-0" style="border: 1px solid #cbdcd1; padding: 12px; background-color: #fbfaf8;" required>
                </div>
                <div class="mb-4">
                    <label class="small text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Password</label>
                    <input type="password" name="password" class="form-control rounded-0" style="border: 1px solid #cbdcd1; padding: 12px; background-color: #fbfaf8;" required>
                </div>
                
                <button type="submit" class="btn btn-premium-sage w-100 py-3 fw-bold text-uppercase" style="letter-spacing: 1px;">Sign In</button>
            </form>
        </div>
    </div>
</div>

<?php echo '</div></body></html>'; ?>