<?php
$page_title = 'Our Apartments';
require_once '../includes/header.php';

// Get filter parameters
$type = isset($_GET['type']) ? clean_input($_GET['type']) : '';
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 0;
$bedrooms = isset($_GET['bedrooms']) ? (int)$_GET['bedrooms'] : 0;

// Pagination
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = ITEMS_PER_PAGE;
$offset = ($page - 1) * $limit;

// Build query
$where_conditions = ["a.is_available = 1"];
$params = [];

if ($type) {
    $where_conditions[] = "a.type = :type";
    $params[':type'] = $type;
}

if ($min_price > 0) {
    $where_conditions[] = "a.price_per_night >= :min_price";
    $params[':min_price'] = $min_price;
}

if ($max_price > 0) {
    $where_conditions[] = "a.price_per_night <= :max_price";
    $params[':max_price'] = $max_price;
}

if ($bedrooms > 0) {
    $where_conditions[] = "a.bedrooms >= :bedrooms";
    $params[':bedrooms'] = $bedrooms;
}

$where_clause = implode(' AND ', $where_conditions);

try {
    // Get total count
    $db->prepare("SELECT COUNT(*) as total FROM apartments a WHERE {$where_clause}");
    foreach ($params as $key => $value) {
        $db->bind($key, $value);
    }
    $count_result = $db->fetch();
    $total_apartments = $count_result['total'];
    $total_pages = ceil($total_apartments / $limit);
    
    // Get apartments
    $db->prepare("
        SELECT a.*, 
               (SELECT image_path FROM apartment_images WHERE apartment_id = a.id AND is_primary = 1 LIMIT 1) as primary_image,
               (SELECT COUNT(*) FROM apartment_images WHERE apartment_id = a.id) as image_count
        FROM apartments a
        WHERE {$where_clause}
        ORDER BY a.is_featured DESC, a.sort_order ASC
        LIMIT :limit OFFSET :offset
    ");
    
    foreach ($params as $key => $value) {
        $db->bind($key, $value);
    }
    $db->bind(':limit', $limit, PDO::PARAM_INT);
    $db->bind(':offset', $offset, PDO::PARAM_INT);
    
    $apartments = $db->fetchAll();
} catch (Exception $e) {
    $apartments = [];
    $total_apartments = 0;
    $total_pages = 0;
}
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Our Apartments</h1>
            <p>Find the perfect apartment for your stay in Kigali</p>
        </div>
        
        <!-- Filters -->
        <div class="filters" style="background: var(--light-bg); padding: 30px; border-radius: var(--border-radius); margin-bottom: 40px;">
            <form method="GET" action="/apartments.php">
                <div class="grid grid-4">
                    <div class="form-group">
                        <label class="form-label">Apartment Type</label>
                        <select name="type" class="form-select">
                            <option value="">All Types</option>
                            <option value="studio" <?php echo $type === 'studio' ? 'selected' : ''; ?>>Studio</option>
                            <option value="one_bedroom" <?php echo $type === 'one_bedroom' ? 'selected' : ''; ?>>One Bedroom</option>
                            <option value="two_bedroom" <?php echo $type === 'two_bedroom' ? 'selected' : ''; ?>>Two Bedroom</option>
                            <option value="three_bedroom" <?php echo $type === 'three_bedroom' ? 'selected' : ''; ?>>Three Bedroom</option>
                            <option value="penthouse" <?php echo $type === 'penthouse' ? 'selected' : ''; ?>>Penthouse</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Min Price (per night)</label>
                        <input type="number" name="min_price" class="form-input" 
                               value="<?php echo $min_price > 0 ? $min_price : ''; ?>" 
                               placeholder="Min price" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Max Price (per night)</label>
                        <input type="number" name="max_price" class="form-input" 
                               value="<?php echo $max_price > 0 ? $max_price : ''; ?>" 
                               placeholder="Max price" min="0">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Bedrooms</label>
                        <select name="bedrooms" class="form-select">
                            <option value="0">Any</option>
                            <option value="1" <?php echo $bedrooms === 1 ? 'selected' : ''; ?>>1+</option>
                            <option value="2" <?php echo $bedrooms === 2 ? 'selected' : ''; ?>>2+</option>
                            <option value="3" <?php echo $bedrooms === 3 ? 'selected' : ''; ?>>3+</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: flex; gap: 15px; margin-top: 20px;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Apply Filters
                    </button>
                    <a href="/apartments.php" class="btn btn-outline">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
        
        <!-- Results -->
        <?php if (!empty($apartments)): ?>
        <p style="margin-bottom: 30px; color: var(--text-light);">
            Showing <?php echo count($apartments); ?> of <?php echo $total_apartments; ?> apartments
        </p>
        
        <div class="grid grid-3">
            <?php foreach ($apartments as $apartment): ?>
            <div class="card">
                <div class="card-image">
                    <?php if ($apartment['primary_image']): ?>
                        <img src="<?php echo $apartment['primary_image']; ?>" 
                             alt="<?php echo clean_input($apartment['name']); ?>" 
                             loading="lazy">
                    <?php else: ?>
                        <img src="/assets/images/placeholder-apartment.jpg" 
                             alt="<?php echo clean_input($apartment['name']); ?>" 
                             loading="lazy">
                    <?php endif; ?>
                    
                    <?php if ($apartment['is_featured']): ?>
                    <span class="card-badge">Featured</span>
                    <?php endif; ?>
                    
                    <?php if ($apartment['image_count'] > 1): ?>
                    <span class="card-badge" style="top: auto; bottom: 15px; background: rgba(0,0,0,0.7);">
                        <i class="fas fa-images"></i> <?php echo $apartment['image_count']; ?> Photos
                    </span>
                    <?php endif; ?>
                </div>
                
                <div class="card-content">
                    <h3 class="card-title"><?php echo clean_input($apartment['name']); ?></h3>
                    <p class="card-description">
                        <?php echo clean_input($apartment['short_description']); ?>
                    </p>
                    
                    <div class="card-meta">
                        <?php if ($apartment['bedrooms'] > 0): ?>
                        <div class="meta-item">
                            <i class="fas fa-bed"></i>
                            <span><?php echo $apartment['bedrooms']; ?> Bedroom<?php echo $apartment['bedrooms'] > 1 ? 's' : ''; ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($apartment['bathrooms'] > 0): ?>
                        <div class="meta-item">
                            <i class="fas fa-bath"></i>
                            <span><?php echo $apartment['bathrooms']; ?> Bathroom<?php echo $apartment['bathrooms'] > 1 ? 's' : ''; ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($apartment['area_sqm']): ?>
                        <div class="meta-item">
                            <i class="fas fa-vector-square"></i>
                            <span><?php echo $apartment['area_sqm']; ?> m²</span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($apartment['max_guests']): ?>
                        <div class="meta-item">
                            <i class="fas fa-users"></i>
                            <span><?php echo $apartment['max_guests']; ?> Guests</span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="card-price">
                        <?php echo format_price($apartment['price_per_night']); ?>
                        <span class="price-label">/ night</span>
                    </div>
                    
                    <?php if ($apartment['price_per_month']): ?>
                    <p style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 15px;">
                        Monthly: <?php echo format_price($apartment['price_per_month']); ?>
                    </p>
                    <?php endif; ?>
                    
                    <a href="/apartment-detail.php?id=<?php echo $apartment['id']; ?>" class="btn btn-primary" style="width: 100%;">
                        View Details
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>&<?php echo http_build_query(array_filter(['type' => $type, 'min_price' => $min_price, 'max_price' => $max_price, 'bedrooms' => $bedrooms])); ?>" 
               class="page-link">&laquo; Previous</a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="?page=<?php echo $i; ?>&<?php echo http_build_query(array_filter(['type' => $type, 'min_price' => $min_price, 'max_price' => $max_price, 'bedrooms' => $bedrooms])); ?>" 
               class="page-link <?php echo $i == $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
            <?php endfor; ?>
            
            <?php if ($page < $total_pages): ?>
            <a href="?page=<?php echo $page + 1; ?>&<?php echo http_build_query(array_filter(['type' => $type, 'min_price' => $min_price, 'max_price' => $max_price, 'bedrooms' => $bedrooms])); ?>" 
               class="page-link">Next &raquo;</a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <div class="text-center" style="padding: 60px 20px;">
            <i class="fas fa-search" style="font-size: 4rem; color: var(--text-light); margin-bottom: 20px;"></i>
            <h3>No apartments found</h3>
            <p style="color: var(--text-light); margin-bottom: 20px;">
                Try adjusting your filters or browse all apartments
            </p>
            <a href="/apartments.php" class="btn btn-primary">View All Apartments</a>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
