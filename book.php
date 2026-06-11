<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];
$msg = "";
$msg_class = "";
$booking_success = false;

if (!isset($_GET['listing_id'])) {
    header("Location: index.php");
    exit;
}

$listing_id = intval($_GET['listing_id']);

$stmt = $pdo->prepare("SELECT l.*, u.full_name, u.township_location 
                       FROM listings l 
                       JOIN users u ON l.seller_id = u.user_id 
                       WHERE l.listing_id = ? AND l.category = 'service'");
$stmt->execute([$listing_id]);
$service = $stmt->fetch();

if (!$service) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['process_booking'])) {
    $appt_date = $_POST['appointment_date'];
    $appt_time = $_POST['appointment_time'];

    if (!empty($appt_date) && !empty($appt_time)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO bookings (buyer_id, listing_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, 'pending')");
            $stmt->execute([$buyer_id, $listing_id, $appt_date, $appt_time]);
            $msg = "Success! Your appointment request has been sent to the seller. They will look at it and accept it soon.";
            $msg_class = "alert-success";
            $booking_success = true;
        } catch (PDOException $e) {
            $msg = "Error booking appointment: " . $e->getMessage();
            $msg_class = "alert-danger";
        }
    } else {
        $msg = "Please choose a valid date and time.";
        $msg_class = "alert-warning";
    }
}

require_once 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        
        <div class="mb-3">
            <a href="index.php" class="btn btn-sm btn-secondary">← Back to Main Website</a>
        </div>

        <div class="card shadow-sm border-0 bg-white">
            <div class="card-header bg-dark text-white fw-bold">Book an Appointment</div>
            <div class="card-body p-4">
                
                <?php if (!empty($msg)): ?>
                    <div class="alert <?= $msg_class ?> p-3 fs-5 text-center fw-bold mb-4"><?= $msg ?></div>
                <?php endif; ?>

                <?php if ($booking_success): ?>
                    <div class="text-center my-4">
                        <p class="fs-5 text-muted">What would you like to do next?</p>
                        <div class="d-grid gap-3 col-10 mx-auto">
                            <a href="index.php" class="btn btn-success btn-lg py-3 fw-bold">Go Back to Homepage</a>
                            <a href="buyer_bookings.php" class="btn btn-outline-primary btn-lg py-3">View My Bookings Status</a>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="mb-4 bg-light p-3 rounded">
                        <h4 class="text-dark fw-bold mb-1"><?= htmlspecialchars($service['title']) ?></h4>
                        <p class="text-muted small mb-2"><?= htmlspecialchars($service['description']) ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-success fw-bold">Price: R<?= number_format($service['price'], 2) ?></span>
                            <span class="text-muted small">Seller: <?= htmlspecialchars($service['full_name']) ?> (Location: <?= htmlspecialchars($service['township_location']) ?>)</span>
                        </div>
                    </div>
                    

                    <form action="book.php?listing_id=<?= $listing_id ?>" method="POST">
                        <input type="hidden" name="process_booking" value="1">
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label class="small text-uppercase fw-bold text-muted">Choose a Date</label>
                                <input type="date" name="appointment_date" class="form-control form-control-lg" min="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-sm-6">
                                <label class="small text-uppercase fw-bold text-muted">Choose a Time</label>
                                <input type="time" name="appointment_time" class="form-control form-control-lg" required>
                            </div>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="index.php" class="btn btn-outline-secondary w-50 py-2">Cancel and Go Back</a>
                            <button type="submit" class="btn btn-primary w-50 py-2 fw-bold">Confirm Booking</button>
                        </div>
                    </form>
                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php echo '</div></body></html>'; ?>