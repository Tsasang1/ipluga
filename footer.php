<footer class="mt-5 py-4 border-top" style="background-color: #fbfaf8; border-color: #b6cbbe !important;">
    <div class="container">
        <div class="row align-items-center justify-content-between text-center text-md-start">
            <div class="col-md-6 mb-3 mb-md-0">
                <span class="fw-bold" style="font-family: 'Playfair Display', Georgia, serif; color: #162a21;">iPlug’a Marketplace</span>
                <p class="text-muted small m-0">Digitizing localized C2C commerce and skilled informal trades.</p>
            </div>
            
            <div class="col-md-12 text-center mt-3 pt-2 border-top" style="border-color: #e1e8e4 !important;">
    <?php 
    // role comparison to avoid lowercase/uppercase mismatch bugs
    $user_role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';
    $current_page = basename($_SERVER['PHP_SELF']);
    
    if (isset($_SESSION['user_id'])): 
        // Strict : If we are viewing any admin/chat files as admin
        if ($user_role === 'admin' || $_SESSION['user_id'] == 1 || $current_page === 'admin_dashboard.php' || ($current_page === 'chat.php' && isset($receiver) && strtolower($receiver['role']) === 'admin')): 
    ?>
            <small class="text-muted font-monospace text-uppercase" style="font-size: 0.75rem; letter-spacing: 0.5px; color: #5a826c !important;">
                System Administrator Session Active
            </small>
        <?php else: ?>
            <a href="chat.php?receiver_id=1" class="btn btn-sm btn-outline-dark rounded-0 px-3 py-2 text-uppercase fw-bold font-monospace" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                Contact System Support / Report an Issue
            </a>
        <?php endif; ?>

    <?php else: ?>
        <small class="text-muted">Need help? <a href="login.php" class="text-dark fw-bold">Log in</a> to establish a secure support ticket channel.</small>
    <?php endif; ?>
</div>
        </div>
    </div>
</footer>
</div> </body>
</html>