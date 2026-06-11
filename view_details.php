<?php
// view_details.php - Detailed Public View for Marketplace Listings
require_once 'db.php';
session_start();

// INPUT VALIDATION: makse sure a valid listing ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$listing_id = intval($_GET['id']);

// DATA RETRIEVAL: Fetch listing details and seller name
$sql = "SELECT l.*, u.full_name as seller_name 
        FROM listings l 
        JOIN users u ON l.seller_id = u.user_id 
        WHERE l.listing_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$listing_id]);
$item = $stmt->fetch();


// DATA EXTRACTION: alt offerings from the same operator 
$more_listings_sql = "SELECT * FROM listings WHERE seller_id = ? AND listing_id != ? LIMIT 3";
$more_stmt = $pdo->prepare($more_listings_sql);
$more_stmt->execute([$item['seller_id'], $listing_id]);
$other_offers = $more_stmt->fetchAll();
// if the listing dont exist
if (!$item) {
    die("Error: The requested marketplace offering does not exist.");
}

require_once 'header.php';
?>

<div class="container py-5">
    <div class="mb-4">
        <a href="index.php" class="btn btn-sm btn-outline-dark rounded-0 px-3 py-2 text-uppercase fw-bold" style="font-size: 0.8rem;">
            ← Back to Marketplace
        </a>
    </div>

    <div class="row g-5">
        <div class="col-md-6">
            <div class="p-4 border text-center shadow-sm" style="background-color: #eef3f0; min-height: 400px; display: flex; align-items: center; justify-content: center;">
                <?php if(!empty($item['image_path']) && file_exists($item['image_path'])): ?>
                    <img src="<?= htmlspecialchars($item['image_path']) ?>" class="img-fluid" style="max-height: 450px; object-fit: contain; mix-blend-mode: multiply;" alt="Service Image">
                <?php else: ?>
                    <span class="text-uppercase font-monospace text-muted small" style="letter-spacing: 1px;">No Graphic Provided</span>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-md-6 d-flex flex-column justify-content-between">
            <div>
                <span class="badge text-uppercase font-monospace mb-2 px-3 py-2" style="background-color: #162a21; color: #ffffff; font-size: 0.75rem; letter-spacing: 0.5px; border-radius: 0;">
                    <?= htmlspecialchars($item['category']) ?>
                </span>
                
                <h1 class="fw-bold text-dark mb-2" style="font-family: 'Playfair Display', Georgia, serif; font-size: 2.5rem;">
                    <?= htmlspecialchars($item['title']) ?>
                </h1>
                
                <div class="h3 fw-bold mb-4" style="color: #284e3a; font-family: 'Inter', sans-serif;">
                    R<?= number_format($item['price'], 2) ?>
                </div>
                
                <hr style="border-color: #b6cbbe;">

                <div class="mb-4">
                    <p class="mb-2 text-dark">
                        <strong>Service Provider:</strong> <?= htmlspecialchars($item['seller_name']) ?>
                    </p>
                    <p class="mb-2 text-dark">
                        <strong>Primary Operational Area / Landmark:</strong> <br>
                        <span class="text-muted font-monospace" style="font-size: 0.95rem; background-color: #f8f9fa; padding: 4px 8px; display: inline-block; border-left: 3px solid #284e3a; margin-top: 5px;">
                            <?= htmlspecialchars($item['directions_landmark']) ?>
                        </span>
                    </p>
                </div>

                <hr style="border-color: #b6cbbe;">

                <div class="mb-4">
                    <h5 class="fw-bold text-dark" style="font-family: 'Playfair Display', Georgia, serif;">Service Scope Description</h5>
                    <p class="text-muted" style="line-height: 1.6; font-size: 0.95rem;">
                        <?= nl2br(htmlspecialchars($item['description'])) ?>
                    </p>
                </div>
            </div>

            <div class="pt-3 border-top" style="border-color: #b6cbbe !important;">
                <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] === 'buyer'): ?>
    <div class="row g-3">
        <div class="col-md-7">
            <form action="book_appointment.php" method="POST" class="p-3 border shadow-sm h-100" style="background-color: #fbfaf8;">
                <input type="hidden" name="listing_id" value="<?= $item['listing_id'] ?>">
                <h6 class="fw-bold text-uppercase small mb-3" style="color: #162a21; letter-spacing: 0.5px;">Schedule Service Booking Node</h6>
                
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="small text-muted mb-1" style="font-size: 0.7rem;">Target Date</label>
                        <input type="date" name="booking_date" class="form-control rounded-0 form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="small text-muted mb-1" style="font-size: 0.7rem;">Preferred Time</label>
                        <input type="time" name="booking_time" class="form-control rounded-0 form-control-sm" required>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-premium-accent w-100 py-2 font-monospace fw-bold text-uppercase" style="font-size: 0.8rem; background-color: #284e3a; color: white; border: none;">
                    Submit Appointment
                </button>
            </form>
        </div>

        <div class="col-md-5 d-flex align-items-stretch">
            <div class="p-3 border w-100 d-flex flex-column justify-content-center text-center shadow-sm" style="background-color: #eef3f0;">
                <h6 class="fw-bold text-uppercase small mb-2" style="color: #162a21;">Need to Discuss details?</h6>
                <p class="text-muted small mb-3">Chat directly with this trader to negotiate terms or custom scope variations.</p>
                <a href="chat.php?receiver_id=<?= $item['seller_id'] ?>" class="btn btn-sm btn-outline-dark rounded-0 py-2.5 fw-bold text-uppercase" style="font-size: 0.75rem;">
                    Open Instant Chat
                </a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-light border rounded-0 p-3 small text-muted text-center">
        Please <a href="login.php" class="fw-bold text-decoration-none" style="color: #284e3a;">log in as a client</a> to submit booking requests or chat with this trader.
    </div>
<?php endif; ?>
            </div>
        </div>
    </div>
</div>
<div class="container mt-5 pt-4 border-top" style="border-color: #b6cbbe !important;">
    <h4 class="mb-4 fw-bold text-dark" style="font-family: 'Playfair Display', Georgia, serif;">More From This Service Provider</h4>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php if (count($other_offers) > 0): ?>
            <?php foreach ($other_offers as $other): ?>
                <div class="col">
                    <div class="card h-100 border-0 rounded-0 p-3 shadow-sm border" style="border-color: #e1e8e4 !important;">
                        <div style="background-color: #eef3f0; height: 140px; display: flex; align-items: center; justify-content: center; padding: 10px;">
                            <?php if(!empty($other['image_path']) && file_exists($other['image_path'])): ?>
                                <img src="<?= htmlspecialchars($other['image_path']) ?>" style="max-height: 100%; max-width: 100%; object-fit: contain; mix-blend-mode: multiply;">
                            <?php else: ?>
                                <span class="text-uppercase small text-muted font-monospace"><?= $other['category'] ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="pt-2">
                            <span class="font-monospace text-uppercase" style="font-size: 0.65rem; color: #5a826c; font-weight: 700;"><?= $other['category'] ?></span>
                            <h6 class="fw-bold text-dark my-1"><?= htmlspecialchars($other['title']) ?></h6>
                            <div class="fw-bold mb-2 small" style="color: #284e3a;">R<?= number_format($other['price'], 2) ?></div>
                            <a href="view_details.php?id=<?= $other['listing_id'] ?>" class="btn btn-sm btn-product-action py-2 text-center text-decoration-none">View Item</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 w-100">
                <p class="text-muted small italic">This operator does not currently feature any other published marketplace listings.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php require_once 'footer.php'; ?>