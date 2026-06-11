<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT DISTINCT u.user_id, u.full_name, u.role, u.township_location, u.is_verified 
                       FROM users u
                       JOIN messages m ON (u.user_id = m.sender_id OR u.user_id = m.receiver_id)
                       WHERE (m.sender_id = ? OR m.receiver_id = ?) AND u.user_id != ?
                       ORDER BY u.full_name ASC");
$stmt->execute([$user_id, $user_id, $user_id]);
$active_chats = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="py-4">
    <div class="mb-4 text-center text-md-start">
        <h1 style="font-family: 'Playfair Display', Georgia, serif; font-size: 2.2rem; font-weight: 700; color: #111111; margin-bottom: 5px;">My Messages</h1>
        <p class="text-muted" style="font-size: 0.95rem;">Active chat channels with community buyers and merchants.</p>
    </div>

    <div class="card border-0 rounded-0 shadow-sm" style="background-color: #faf7f5;">
        <div class="card-body p-0">
            <div class="list-group list-group-flush rounded-0">
                <?php if (count($active_chats) > 0): ?>
                    <?php foreach ($active_chats as $chat): ?>
    <div class="list-group-item list-group-item-action p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center bg-transparent gap-3" style="border-bottom: 1px solid #eaeaea;">
        <div>
            <h6 class="mb-1 fw-bold text-dark" style="font-size: 1.05rem;">
    <?php 
    if (strtolower(trim($chat['role'])) === 'admin' || intval($chat['user_id']) === 1) {
        echo "System Support";
    } else {
        echo htmlspecialchars($chat['full_name']);
    }
    ?>
</h6>
            <small class="text-muted d-block mb-1" style="font-size: 0.85rem;">
                Location Parameter: <?= htmlspecialchars($chat['township_location']) ?> &nbsp;|&nbsp; 
                Classification: <span class="text-uppercase fw-bold text-dark" style="font-size: 0.75rem;"><?= $chat['role'] ?></span>
            </small>
        </div>
        
        <div class="d-flex gap-2">
            <a href="chat.php?receiver_id=<?= $chat['user_id'] ?>" class="btn btn-sm btn-dark rounded-0 px-3 py-2 text-uppercase fw-bold" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                Open Ticket Box
            </a>

            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['user_id'] == 1): ?>
    <a href="admin_dashboard.php?toggle_verify_id=<?= $chat['user_id'] ?>" class="btn btn-sm btn-outline-success rounded-0 px-2 py-2 text-uppercase fw-bold" style="font-size: 0.7rem;">
        Toggle Verify
    </a>
    <a href="admin_dashboard.php?delete_user_id=<?= $chat['user_id'] ?>" class="btn btn-sm btn-outline-danger rounded-0 px-2 py-2 text-uppercase fw-bold" style="font-size: 0.7rem;" onclick="return confirm('Completely purge this user account and all associated marketplace rows?');">
        Purge User
    </a>
<?php endif; ?>
        </div>
    </div>
<?php endforeach; ?>
                <?php else: ?>
                    <div class="text-center p-5 text-muted" style="font-size: 0.95rem;">Your inbox tray is currently empty. Visit the homepage marketplace to start a conversation .</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>



<?php echo '</div></body></html>'; ?>