<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: login.php");
    exit;
}

$buyer_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT b.*, l.title as service_title, l.price, u.full_name as provider_name, u.township_location 
                       FROM bookings b 
                       JOIN listings l ON b.listing_id = l.listing_id 
                       JOIN users u ON l.seller_id = u.user_id 
                       WHERE b.buyer_id = ? 
                       ORDER BY b.booking_id DESC");
$buyer_id = $_SESSION['user_id'];
$stmt->execute([$buyer_id]);
$my_bookings = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="row mb-4">
    <div class="col">
        <div class="p-4 bg-white rounded shadow-sm border-start border-4 border-secondary">
            <h1 class="h3 mb-1 text-dark fw-bold">My Requested Service Reservations</h1>
            <p class="text-muted mb-0">Track real time responses from local services below.</p>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 bg-white">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small uppercase font-monospace">
                    <tr>
                        <th class="ps-3">Service Booked</th>
                        <th>Provider</th>
                        <th>Date & Time Details</th>
                        <th>Cost</th>
                        <th class="text-end pe-3">Current Status</th>
                    </tr>
                </thead>
                <tbody class="small">
                    <?php if (count($my_bookings) > 0): ?>
                        <?php foreach ($my_bookings as $b): ?>
                            <tr>
                                <td class="ps-3 fw-bold text-dark"><?= htmlspecialchars($b['service_title']) ?></td>
                                
                                <td>
                                    <div class="fw-bold"><?= htmlspecialchars($b['provider_name']) ?></div>
                                    <div class="text-muted text-xs"> <?= htmlspecialchars($b['township_location']) ?></div>
                                </td>
                                <td> <?= $b['appointment_date'] ?><br> <?= substr($b['appointment_time'], 0, 5) ?></td>
                                <td class="font-monospace fw-bold text-success">R<?= number_format($b['price'], 2) ?></td>
                                <td class="text-end pe-3">
                                    <?php if ($b['status'] == 'pending'): ?>
                                        <span class="badge bg-warning text-dark uppercase">Awaiting Vendor Approval</span>
                                    <?php elseif ($b['status'] == 'confirmed'): ?>
                                        <span class="badge bg-success uppercase">Confirmed / Approved</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger uppercase">Cancelled</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted py-4">You have not submitted any service reservations yet.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php echo '</div></body></html>'; ?>