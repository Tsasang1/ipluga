<?php
require_once 'db.php';
session_start();

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$location = isset($_GET['location']) ? trim($_GET['location']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$sql = "SELECT l.*, u.full_name, u.township_location, u.is_verified 
        FROM listings l 
        JOIN users u ON l.seller_id = u.user_id 
        WHERE 1=1";
$params = [];
if (!empty($search)) {
    // Updated to search titles descriptions  the selle full name
    $sql .= " AND (l.title LIKE ? OR l.description LIKE ? OR u.full_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%"; // to the user full name field
}
if (!empty($location)) {
    $sql .= " AND u.township_location LIKE ?";
    $params[] = "%$location%";
}
if (!empty($category)) {
    $sql .= " AND l.category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY l.listing_id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();

require_once 'header.php';
?>

<style>
    .section-title { font-size: 2.4rem; font-weight: 700; margin-bottom: 5px; }
    .section-subtitle { font-size: 1rem; color: #4a6355; margin-bottom: 30px; }
    
    /* Green Filter Panel  */
    .search-card { background-color: #deede4; border: 1px solid #cbdcd1; border-radius: 0; margin-bottom: 40px; padding: 10px; }
    .form-control-custom { border: 1px solid #b6cbbe; border-radius: 0; padding: 12px; font-size: 0.9rem; background-color: #ffffff; color: #2b2b2b; }
    .form-control-custom:focus { border-color: #1e382b; box-shadow: none; }
    
    /*  Forest Green Search  Button */
    .btn-search { background-color: #1e382b; color: #ffffff; border-radius: 0; padding: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem; border: none; transition: background-color 0.2s ease; }
    .btn-search:hover { background-color: #112119; }

    /*  Product Item  */
    .product-card { border: none; border-radius: 0; background: #ffffff; padding: 15px; border: 1px solid #e1e8e4; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
    
    .product-image-container { background-color: #eef3f0; height: 260px; display: flex; align-items: center; justify-content: center; position: relative; overflow: hidden; padding: 15px; }
    .product-image-container img { max-height: 100%; max-width: 100%; object-fit: contain; mix-blend-mode: multiply; }
    
    .card-meta-category { font-size: 0.75rem; text-transform: uppercase; color: #5a826c; font-weight: 700; letter-spacing: 1px; margin-top: 15px; display: block; }
    .card-item-title { font-size: 1.15rem; font-weight: 700; color: #162a21; margin: 5px 0 4px 0; text-decoration: none; display: block; line-height: 1.3; }
    .card-item-desc { font-size: 0.85rem; color: #555555; margin-bottom: 15px; line-height: 1.4; }
    .card-seller-info { font-size: 0.8rem; color: #666666; border-top: 1px solid #edf2ef; padding-top: 10px; margin-bottom: 15px; }
    
   
    .card-price-tag { font-size: 1.2rem; font-weight: 700; color: #284e3a; text-align: right; margin-bottom: 12px; font-family: 'Inter', sans-serif; }
    
    .btn-product-action { background-color: #284e3a; color: #ffffff; border: none; border-radius: 0px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; padding: 12px; width: 100%; text-align: center; text-decoration: none; display: block; transition: background-color 0.2s ease; }
    .btn-product-action:hover { background-color: #1b3527; color: #ffffff; }
</style>

<div class="mt-3 mb-2 text-center text-md-start">
    <h1 class="section-title">The iPlug’a Standard</h1>
    <p class="section-subtitle">Connecting community consumers with verified local traders and artisans.</p>
</div>

<!-- Search Form Dashboard Interface  -->
<div class="card search-card shadow-sm">
    <div class="card-body p-3">
        <form action="index.php" method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-custom" placeholder="Search product or service..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-md-3">
                <input type="text" name="location" class="form-control form-control-custom" placeholder="Filter by Township / Area..." value="<?= htmlspecialchars($location) ?>">
            </div>
            <div class="col-md-3">
                 <select name="category" class="form-select form-control-custom">
    <option value="">All Categories</option>
    <option value="Salon & Beauty" <?= $category == 'Salon & Beauty' ? 'selected' : '' ?>>Salon & Beauty</option>
    <option value="Home Maintenance & Bricklaying" <?= $category == 'Home Maintenance & Bricklaying' ? 'selected' : '' ?>>Home Maintenance & Bricklaying</option>
    <option value="Painting & Contracting" <?= $category == 'Painting & Contracting' ? 'selected' : '' ?>>Painting & Contracting</option>
    <option value="Gardening & Landscaping" <?= $category == 'Gardening & Landscaping' ? 'selected' : '' ?>>Gardening & Landscaping</option>
</select>

            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-search w-100">Search Now</button>
            </div>
        </form>
    </div>
</div>

<!-- Grid  Output Cards  -->
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mt-2">
    <?php if (count($items) > 0): ?>
        <?php foreach ($items as $item): ?>
            <div class="col">
                <div class="card h-100 product-card">
                    
                    <div class="product-image-container">
                        <?php if(!empty($item['image_path']) && file_exists($item['image_path'])): ?>
                            <img src="<?= htmlspecialchars($item['image_path']) ?>" alt="Market Grid Inventory Item">
                        <?php else: ?>
                            <div class="text-muted font-monospace text-uppercase small" style="letter-spacing:1px; opacity: 0.5; color: #4a6355 !important;"><?= htmlspecialchars($item['category']) ?> Display</div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-body p-0 pt-3 d-flex flex-column justify-content-between">
                        <div>
                            <span class="card-meta-category"><?= htmlspecialchars($item['category']) ?></span>
                            <h3 class="card-item-title"><?= htmlspecialchars($item['title']) ?></h3>
                            <p class="card-item-desc"><?= htmlspecialchars(substr($item['description'], 0, 75)) ?>...</p>
                            
                            <div class="card-seller-info">
                                <div class="fw-bold text-dark" style="font-size:0.85rem;">
                                    <?= htmlspecialchars($item['full_name']) ?>
                                    <?php if ($item['is_verified']): ?>
                                        <span class="text-success ms-1" style="font-size:0.75rem; font-weight:700;">✓ Verified</span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size: 0.8rem; color: #666666;">Area: <?= htmlspecialchars($item['township_location']) ?></div>
                            </div>
                        </div>

                        <div>
                            <div class="card-price-tag">R<?= number_format($item['price'], 2) ?></div>
                            
                            <a href="view_details.php?id=<?= $item['listing_id'] ?>" class="btn-product-action">
    View Offering Details
</a>
                        </div>
                    </div>

                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 w-100">
            <div class="alert alert-light border text-center p-4 text-muted rounded-0">No marketplace offerings found matching your filter criteria.</div>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'footer.php'; ?>