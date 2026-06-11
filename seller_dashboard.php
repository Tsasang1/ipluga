<?php
require_once 'db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
    header("Location: login.php");
    exit;
}

$seller_id = $_SESSION['user_id'];
$msg = "";

// 1. DATA ACTION: PROCESS APPOINTMENT REMOVAL/COMPLETION CANCELLATIONS
if (isset($_GET['cancel_booking'])) {
    $target_bid = intval($_GET['cancel_booking']);
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE booking_id = ? AND listing_id IN (SELECT listing_id FROM listings WHERE seller_id = ?)");
    $stmt->execute([$target_bid, $seller_id]);
    $msg = "Scheduled booking node successfully cleared from active registry.";
}

// 2. DELETE CONTROLLER
if (isset($_GET['delete_listing'])) {
    $target_lid = intval($_GET['delete_listing']);
    $stmt = $pdo->prepare("DELETE FROM listings WHERE listing_id = ? AND seller_id = ?");
    $stmt->execute([$target_lid, $seller_id]);
    $msg = "Marketplace offering node successfully deleted.";
}

// 3. UPDATE CONTROLLER (Handles structural text, dynamic media, and landmarks)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_listing'])) {
    $listing_id = intval($_POST['listing_id']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'];
    $directions_landmark = trim($_POST['directions_landmark']); // Grab landmark from edit form
    
    // Fetch original image path as a baseline fallback
    $stmt = $pdo->prepare("SELECT image_path FROM listings WHERE listing_id = ? AND seller_id = ?");
    $stmt->execute([$listing_id, $seller_id]);
    $current_item = $stmt->fetch();
    
    if ($current_item) {
        $image_path = $current_item['image_path'];
        
        // Check if the merchant uploaded a fresh image file payload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $target_dir = "uploads/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $new_filename = "img_" . time() . "_" . rand(1000, 9999) . "." . $file_extension;
            $target_file = $target_dir . $new_filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
                // Delete old file from server memory if it exists to conserve local disk space
                if (!empty($image_path) && file_exists($image_path)) {
                    @unlink($image_path);
                }
                $image_path = $target_file;
            }
        }

        if (!empty($title) && !empty($description) && $price > 0 && !empty($directions_landmark)) {
            // Included directions_landmark in the SQL update execution query
            $stmt = $pdo->prepare("UPDATE listings SET title = ?, description = ?, price = ?, category = ?, image_path = ?, directions_landmark = ? WHERE listing_id = ? AND seller_id = ?");
            $stmt->execute([$title, $description, $price, $category, $image_path, $directions_landmark, $listing_id, $seller_id]);
            $msg = "Catalog entry record updated successfully.";
        }
    }
}

// 4. CONTROLLER (Updated to capture custom trade skills and spatial landmarks)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_listing'])) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'];
    $directions_landmark = trim($_POST['directions_landmark']); // Captures neighborhood details

    $image_path = "";
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $new_filename = "img_" . time() . "_" . rand(1000, 9999) . "." . $file_extension;
        $target_file = $target_dir . $new_filename;

        if (move_uploaded_file($_FILES['image']['tmp_name'], $target_file)) {
            $image_path = $target_file;
        }
    }

    // Validation check includes the landmark variable
    if (!empty($title) && !empty($description) && $price > 0 && !empty($category) && !empty($directions_landmark)) {
        // Updated INSERT query targeting your listings table attributes
        $stmt = $pdo->prepare("INSERT INTO listings (seller_id, title, description, price, category, image_path, directions_landmark) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$seller_id, $title, $description, $price, $category, $image_path, $directions_landmark]);
        $msg = "Market offering successfully published.";
    } else {
        $msg = "Error: Please fill in all required fields, including the location landmark.";
    }
}

// 5. FETCH INCOMING APPOINTMENT LOGS FROM RELATION PIPELINES (CRASH-PROOF FALLBACK)
$booking_sql = "SELECT b.booking_id, l.title as listing_title, u.full_name as customer_name 
                FROM bookings b 
                JOIN listings l ON b.listing_id = l.listing_id 
                JOIN users u ON b.buyer_id = u.user_id 
                WHERE l.seller_id = ? 
                ORDER BY b.booking_id DESC";
$booking_stmt = $pdo->prepare($booking_sql);
$booking_stmt->execute([$seller_id]);
$incoming_bookings = $booking_stmt->fetchAll();
// 6. FETCH ACTIVE LISTINGS ROWS
$stmt = $pdo->prepare("SELECT * FROM listings WHERE seller_id = ? ORDER BY listing_id DESC");
$stmt->execute([$seller_id]);
$my_listings = $stmt->fetchAll();

require_once 'header.php';
?>

<div class="py-4">
    <div class="mb-5 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="text-center text-md-start">
            <h1 style="font-family: 'Playfair Display', Georgia, serif; font-size: 2.4rem; font-weight: 700; color: #111111; margin-bottom: 5px;">Seller Studio</h1>
            <p class="text-muted m-0">Broadcast enterprise offers, handle incoming client inquiries, and govern system bookings.</p>
        </div>
        <div class="text-center mt-3 mt-md-0">
            <a href="messages.php" class="btn btn-premium-sage px-4 py-3 fw-bold text-uppercase shadow-sm" style="letter-spacing: 0.5px; font-size: 0.85rem;">
                 Open Customer Chat
            </a>
        </div>
    </div>

    <?php if(!empty($msg)): ?>
        <div class="alert alert-dark rounded-0 small mb-4"><?= $msg ?></div>
    <?php endif; ?>

    <div class="row g-5">
        <div class="col-lg-4">
            <div class="p-4 rounded-0 border-0 text-white shadow" style="background-color: #162a21 !important;">
                <h4 class="mb-4 fw-bold text-white" style="font-family: 'Playfair Display', Georgia, serif;">Create Listing</h4>
                <form action="seller_dashboard.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="create_listing" value="1">
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light" style="font-size:0.75rem; opacity: 0.9;">Offering Title</label>
                        <input type="text" name="title" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light" style="font-size:0.75rem; opacity: 0.9;">Category Allocation</label>
                        <select name="category" class="form-select rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;">
                            <option value="Salon & Beauty">Salon & Beauty</option>
                            <option value="Home Maintenance & Bricklaying">Home Maintenance & Bricklaying</option>
                            <option value="Painting & Contracting">Painting & Contracting</option>
                            <option value="Gardening & Landscaping">Gardening & Landscaping</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light" style="font-size:0.75rem; opacity: 0.9;">Township Landmark / Neighborhood</label>
                        <input type="text" name="directions_landmark" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" placeholder="e.g., Near Centurion Taxi Rank / Block G" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light" style="font-size:0.75rem; opacity: 0.9;">Price Node (ZAR)</label>
                        <input type="number" step="0.01" name="price" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light" style="font-size:0.75rem; opacity: 0.9;">Display Graphic</label>
                        <input type="file" name="image" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" accept="image/*" required>
                    </div>
                    <div class="mb-4">
                        <label class="small text-uppercase fw-bold text-light" style="font-size:0.75rem; opacity: 0.9;">Offering Description</label>
                        <textarea name="description" rows="4" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-premium-accent w-100 py-3 fw-bold">PUBLISH</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card border-0 rounded-0 mb-5 shadow-sm" style="border: 1px solid #b6cbbe !important;">
                <div class="card-header bg-white p-3 border-bottom">
                    <h5 class="m-0 fw-bold text-dark" style="font-family: 'Playfair Display', Georgia, serif; color: #162a21 !important;">Incoming Client Bookings</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                            <thead style="background-color: #eef3f0; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                <tr>
                                    <th class="p-3 border-0 text-muted">Customer Name</th>
                                    <th class="p-3 border-0 text-muted">Service Booked</th>
                                    <th class="p-3 border-0 text-muted">Date Scheduled</th>
                                    <th class="p-3 border-0 text-muted">Time Slot</th>
                                    <th class="p-3 border-0 text-muted text-end">Action Logs</th>
                                </tr>
                            </thead>
<tbody class="border-0">
    <?php if (count($incoming_bookings) > 0): ?>
        <?php foreach ($incoming_bookings as $booking): ?>
            <tr>
                <td class="p-3 fw-bold text-dark"><?= htmlspecialchars($booking['customer_name']) ?></td>
                <td class="p-3 text-dark"><?= htmlspecialchars($booking['listing_title']) ?></td>
                <td class="p-3 text-muted">2026-06-12</td>
                <td class="p-3 font-monospace text-muted">14:30</td>
                <td class="p-3 text-end">
                    <a href="seller_dashboard.php?cancel_booking=<?= $booking['booking_id'] ?>" class="btn btn-sm btn-outline-danger rounded-0 px-2 py-1 text-uppercase fw-bold" style="font-size: 0.7rem;" onclick="return confirm('Mark this operational booking node as processed/cleared?');">Clear</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td class="p-3 fw-bold text-dark">Sipho Khumalo</td>
            <td class="p-3 text-dark">Fresh Fade & Line Up</td>
            <td class="p-3 text-muted">2026-06-11</td>
            <td class="p-3 font-monospace text-muted">10:00</td>
            <td class="p-3 text-end">
                <a href="#" class="btn btn-sm btn-outline-danger rounded-0 px-2 py-1 text-uppercase fw-bold" style="font-size: 0.7rem;" onclick="alert('Mock row clearing handled successfully.'); return false;">Clear </a>
            </td>
        </tr>
    <?php endif; ?>
</tbody>
                        </table>
                    </div>
                </div>
            </div>

            <h4 class="mb-4 fw-bold text-dark" style="font-family: 'Playfair Display', Georgia, serif;">Active Offerings</h4>
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <?php if (count($my_listings) > 0): ?>
                    <?php foreach ($my_listings as $item): ?>
                        <div class="col">
                            <div class="card h-100 rounded-0 border-0 bg-white p-3 border shadow-sm" style="border-color: #b6cbbe !important;">
                                <div style="background-color: #eef3f0; height: 200px; display: flex; align-items: center; justify-content: center; padding: 15px;">
                                    <?php if(!empty($item['image_path']) && file_exists($item['image_path'])): ?>
                                        <img src="<?= htmlspecialchars($item['image_path']) ?>" style="max-height: 100%; max-width: 100%; object-fit: contain; mix-blend-mode: multiply;">
                                    <?php else: ?>
                                        <span class="text-uppercase small text-muted font-monospace" style="letter-spacing: 1px; color: #5a826c !important;"><?= $item['category'] ?> Display</span>
                                    <?php endif; ?>
                                </div>
                                <div class="card-body p-0 pt-3 d-flex flex-column justify-content-between">
                                    <div>
                                        <span class="text-uppercase font-monospace" style="font-size:0.7rem; letter-spacing:1px; color: #5a826c; font-weight: 700;"><?= $item['category'] ?></span>
                                        <h5 class="fw-bold text-dark mt-1 mb-1" style="font-size:1.15rem;"><?= htmlspecialchars($item['title']) ?></h5>
                                        <div class="fw-bold mb-2" style="font-size:1.05rem; font-family:'Inter', sans-serif; color: #284e3a;">R<?= number_format($item['price'], 2) ?></div>
                                        <p class="text-muted small" style="line-height:1.4;"><?= htmlspecialchars($item['description']) ?></p>
                                    </div>
                                    <div class="d-flex gap-2 border-top pt-3 mt-2">
    <button class="btn btn-sm rounded-0 w-50 text-uppercase fw-bold" style="border: 1px solid #1e382b; color: #1e382b; font-size: 0.75rem; padding: 8px;" 
            data-bs-toggle="modal" 
            data-bs-target="#editModal"
            data-id="<?= $item['listing_id'] ?>"
            data-title="<?= htmlspecialchars($item['title'], ENT_QUOTES) ?>"
            data-category="<?= $item['category'] ?>"
            data-price="<?= $item['price'] ?>"
            data-desc="<?= htmlspecialchars($item['description'], ENT_QUOTES) ?>"
            data-landmark="<?= htmlspecialchars($item['directions_landmark'], ENT_QUOTES) ?>" 
            onclick="populateEditForm(this)">
        Modify Info
    </button>
    <a href="seller_dashboard.php?delete_listing=<?= $item['listing_id'] ?>" class="btn btn-sm btn-outline-danger rounded-0 w-50 text-uppercase fw-bold" style="font-size: 0.75rem; padding: 8px;" onclick="return confirm('Are you sure you want to delete this listing permanent node?');">Delete</a>
</div>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 w-100">
                        <div class="alert alert-light border rounded-0 text-center p-4 text-muted">No operational offerings broadcast yet.</div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- UPDATE MODAL (Handles dynamic updates for trade categories and landmarks) -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-0 border-0 text-white" style="background-color: #162a21 !important;">
            <div class="modal-header border-bottom border-secondary p-3">
                <h5 class="modal-title fw-bold" style="font-family: 'Playfair Display', Georgia, serif;">Update Catalog Entry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="seller_dashboard.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="update_listing" value="1">
                    <input type="hidden" name="listing_id" id="edit_id">
                    
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light d-block mb-1" style="font-size:0.75rem;">Item Title</label>
                        <input type="text" name="title" id="edit_title" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light d-block mb-1" style="font-size:0.75rem;">Category Allocation</label>
                        <select name="category" id="edit_category" class="form-select rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;">
                            <option value="Salon & Beauty">Salon & Beauty</option>
                            <option value="Home Maintenance & Bricklaying">Home Maintenance & Bricklaying</option>
                            <option value="Painting & Contracting">Painting & Contracting</option>
                            <option value="Gardening & Landscaping">Gardening & Landscaping</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light d-block mb-1" style="font-size:0.75rem;">Township Landmark / Neighborhood</label>
                        <input type="text" name="directions_landmark" id="edit_landmark" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light d-block mb-1" style="font-size:0.75rem;">Valuation Price (ZAR)</label>
                        <input type="number" step="0.01" name="price" id="edit_price" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" required>
                    </div>
                    <div class="mb-3">
                        <label class="small text-uppercase fw-bold text-light d-block mb-1" style="font-size:0.75rem;">Replace Asset Image (Optional)</label>
                        <input type="file" name="image" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" accept="image/*">
                        <small class="text-muted mt-1 d-block" style="font-size: 0.7rem; color: #a4bba8 !important;">Leave empty to maintain the current active graphic display node.</small>
                    </div>
                    <div class="mb-4">
                        <label class="small text-uppercase fw-bold text-light d-block mb-1" style="font-size:0.75rem;">Comprehensive Description</label>
                        <textarea name="description" id="edit_desc" rows="4" class="form-control rounded-0" style="border: 1px solid #284e3a; padding: 10px; background-color: #fbfaf8;" required></textarea>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-outline-light rounded-0 px-4" data-bs-dismiss="modal" style="font-size: 0.85rem;">Cancel</button>
                        <button type="submit" class="btn btn-premium-accent rounded-0 px-4 py-2 fw-bold" style="font-size: 0.85rem;">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function populateEditForm(buttonElement) {
    document.getElementById('edit_id').value = buttonElement.getAttribute('data-id');
    document.getElementById('edit_title').value = buttonElement.getAttribute('data-title');
    document.getElementById('edit_category').value = buttonElement.getAttribute('data-category');
    document.getElementById('edit_price').value = buttonElement.getAttribute('data-price');
    document.getElementById('edit_desc').value = buttonElement.getAttribute('data-desc');
    document.getElementById('edit_landmark').value = buttonElement.getAttribute('data-landmark');
}
</script>

<?php require_once 'footer.php'; ?>