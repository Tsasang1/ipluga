<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$sender_id = $_SESSION['user_id'];
$receiver_id = isset($_GET['receiver_id']) ? intval($_GET['receiver_id']) : 0;

if ($receiver_id === $sender_id || $receiver_id === 0) {
    header("Location: index.php");
    exit;
}

// FIX Added user explicitly to the SELECT query to clearerror
$stmt = $pdo->prepare("SELECT user_id, full_name, role FROM users WHERE user_id = ?");
$stmt->execute([$receiver_id]);
$receiver = $stmt->fetch();

if (!$receiver) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_msg'])) {
    $message_text = trim($_POST['message_text']);
    if (!empty($message_text)) {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_text) VALUES (?, ?, ?)");
        $stmt->execute([$sender_id, $receiver_id, $message_text]);
    }
}

$stmt = $pdo->prepare("SELECT * FROM messages 
                       WHERE (sender_id = ? AND receiver_id = ?) 
                          OR (sender_id = ? AND receiver_id = ?) 
                       ORDER BY sent_at ASC");
$stmt->execute([$sender_id, $receiver_id, $receiver_id, $sender_id]);
$chat_history = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="row justify-content-center py-4">
    <div class="col-md-8 col-lg-6">
        <div class="mb-3">
            <a href="messages.php" class="text-uppercase fw-bold text-dark small text-decoration-none" style="letter-spacing: 1px;">← Return to Inbox</a>
        </div>

        <div class="card border-0 rounded-0 shadow-sm" style="border: 1px solid #eaeaea !important;">
            
            <div class="card-header bg-white p-3 border-bottom d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="m-0 fw-bold text-dark" style="font-family: 'Playfair Display', Georgia, serif; font-size: 1.25rem;">
    <?php 
    if (isset($receiver['role']) && (strtolower(trim($receiver['role'])) === 'admin' || intval($receiver['user_id']) === 1)) {
        echo "System Support";
    } else {
        echo htmlspecialchars($receiver['full_name']);
    }
    ?>
</h5>
                    
                    <?php if (isset($receiver['role']) && strtolower(trim($receiver['role'])) !== 'admin' && intval($receiver['user_id']) !== 1): ?>
                        <a href="index.php?search=<?= urlencode($receiver['full_name']) ?>" class="small text-decoration-none" style="color: #284e3a; font-size: 0.8rem; font-weight: 600;">
                         View Seller's Offerings
                        </a>
                    <?php endif; ?>
                </div>
                <span class="text-uppercase text-muted fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;"><?= htmlspecialchars($receiver['role']) ?></span>
            </div>
            
            <div class="card-body overflow-auto p-4" id="chatWindow" style="height: 380px; background-color: #faf7f5;">
                <?php if (count($chat_history) > 0): ?>
                    <?php foreach ($chat_history as $msg): ?>
                        <div class="mb-3 d-flex <?= $msg['sender_id'] == $sender_id ? 'justify-content-end' : 'justify-content-start' ?>">
                            <div class="p-3 rounded-0 max-width-75 shadow-sm" style="font-size: 0.9rem; line-height: 1.4; max-width: 80%; <?= $msg['sender_id'] == $sender_id ? 'background-color: #7d5244; color: #ffffff;' : 'background-color: #ffffff; color: #2b2b2b; border: 1px solid #eaeaea;' ?>">
                                <p class="p-0 m-0"><?= htmlspecialchars($msg['message_text']) ?></p>
                                <small class="d-block text-end mt-1" style="font-size: 0.7rem; opacity: 0.8;">
                                    <?= substr($msg['sent_at'], 11, 5) ?>
                                </small>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-center text-muted my-5" id="emptyNotice" style="font-size: 0.9rem;">No messages exchanged yet. Use the prompt below to connect.</p>
                <?php endif; ?>
            </div>

            <div class="card-footer bg-white border-top p-3">
                <form action="chat.php?receiver_id=<?= $receiver_id ?>" method="POST" id="chatForm">
                    <input type="hidden" name="send_msg" value="1">
                    <div class="input-group">
                        <input type="text" name="message_text" id="messageInput" class="form-control rounded-0" placeholder="Write your message details..." required autocomplete="off" style="border: 1px solid #e0e0e0; padding: 12px; font-size: 0.9rem;">
                        <button type="submit" class="btn btn-premium-primary" style="background-color: #284e3a; color: white; border: none; padding: 0 20px; font-weight: 600; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.5px;">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var chatWindow = document.getElementById("chatWindow");
    if (chatWindow) { chatWindow.scrollTop = chatWindow.scrollHeight; }

    var chatForm = document.getElementById("chatForm");
    var messageInput = document.getElementById("messageInput");

    chatForm.addEventListener("submit", function(event) {
        if (messageInput.value.trim() === "") {
            event.preventDefault();
            alert("Please type a message before sending.");
        }
    });
});
</script>

<?php require_once 'footer.php'; ?>