<?php
require_once 'db.php';
$msg = "";
$msg_class = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $township = trim($_POST['township_location']);
    $role = $_POST['role'];

    if (!empty($full_name) && !empty($email) && !empty($password) && !empty($township)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, township_location, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$full_name, $email, $hashed_password, $township, $role]);
            $msg = "Registration successful! You can now log in.";
            $msg_class = "alert-success";
        } catch (PDOException $e) {
            if ($e->errorInfo[1] == 1062) {
                $msg = "Error: That email address is already registered.";
            } else {
                $msg = "Registration failed. Please try again.";
            }
            $msg_class = "alert-danger";
        }
    } else {
        $msg = "Please fill out all required fields.";
        $msg_class = "alert-warning";
    }
}
require_once 'header.php';
?>

<div class="row justify-content-center mt-4">
    <div class="col-md-6">
        
<div class="p-5 rounded-0 border bg-white" style="border-color: #cbdcd1 !important; box-shadow: 0 4px 15px rgba(0,0,0,0.03);">
    <h2 class="mb-4 text-center fw-bold text-dark" style="font-family: 'Playfair Display', Georgia, serif;">Create Account</h2>
    
    <?php if (!empty($msg)): ?>
        <div class="alert <?= $msg_class ?> rounded-0 small"><?= $msg ?></div>
    <?php endif; ?>
    
    <form action="register.php" method="POST">
        <div class="mb-3">
            <label class="small text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Full Name / Trading Name</label>
            <input type="text" name="full_name" class="form-control rounded-0" style="border: 1px solid #cbdcd1; padding: 12px; background-color: #fbfaf8;" required>
        </div>
        <div class="mb-3">
            <label class="small text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Email Address</label>
            <input type="email" name="email" class="form-control rounded-0" style="border: 1px solid #cbdcd1; padding: 12px; background-color: #fbfaf8;" required>
        </div>
        <div class="mb-3">
            <label class="small text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Password</label>
            <input type="password" name="password" class="form-control rounded-0" style="border: 1px solid #cbdcd1; padding: 12px; background-color: #fbfaf8;" required
            minlength="8" 
       pattern="(?=.*\d)(?=.*[A-Z]).{8,}" 
       title="Password must be at least 8 characters long, include at least one uppercase letter, and one number.">
        </div>
        <div class="mb-3">
            <label class="small text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Township Location</label>
            <input type="text" name="township_location" class="form-control rounded-0" style="border: 1px solid #cbdcd1; padding: 12px; background-color: #fbfaf8;" required>
        </div>  
        <div class="mb-4">
            <label class="small text-uppercase fw-bold text-muted" style="font-size: 0.75rem; letter-spacing: 0.5px;">Account Type</label>
            <select name="role" class="form-select rounded-0" style="border: 1px solid #cbdcd1; padding: 12px; background-color: #fbfaf8;">
                <option value="buyer">Buyer (Sourcing goods & services)</option>
                <option value="seller">Seller / Informal Trader</option>
            </select>
        </div>
        <!-- Turned this into a solid button using theme green -->
        <button type="submit" class="btn btn-premium-sage w-100 py-3 fw-bold text-uppercase" style="letter-spacing: 1px;">Create Account</button>
    </form>
</div>
                <button type="submit" class="btn btn-premium-primary w-100 py-3 fw-bold">Create Account</button>
            </form>
        </div>
    </div>
</div>

<?php echo '</div></body></html>'; ?>