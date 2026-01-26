<?php
$page_title = 'Apartment Details';
require_once '../includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$id) {
    header('Location: /apartments.php');
    exit;
}

try {
    // Get apartment details
    $db->prepare("SELECT * FROM apartments WHERE id = :id AND is_available = 1");
    $db->bind(':id', $id);
    $apartment = $db->fetch();

    if (!$apartment) {
        header('Location: /apartments.php');
        exit;
    }

    // Get images
    $db->prepare("SELECT * FROM apartment_images WHERE apartment_id = :id ORDER BY is_primary DESC, sort_order ASC");
    $db->bind(':id', $id);
    $images = $db->fetchAll();

    // Features decode
    $features = json_decode($apartment['features'], true) ?: [];

} catch (Exception $e) {
    die("Error loading apartment details.");
}
?>

<section class="section" style="padding-bottom: 0;">
    <div class="container">
        <a href="/apartments.php" class="btn btn-outline" style="margin-bottom: 30px;">
            <i class="fas fa-arrow-left"></i> Back to All Apartments
        </a>
        
        <div class="grid grid-2">
            <!-- Image Gallery -->
            <div class="gallery-container">
                <div class="main-image" style="margin-bottom: 15px;">
                    <?php 
                    $primary = array_filter($images, fn($img) => $img['is_primary']) ?: $images;
                    $primary_path = !empty($primary) ? reset($primary)['image_path'] : '/assets/images/placeholder-apartment.jpg';
                    ?>
                    <img id="current-image" src="<?php echo $primary_path; ?>" alt="<?php echo clean_input($apartment['name']); ?>" style="width:100%; border-radius:12px; box-shadow:0 4px 15px rgba(0,0,0,0.1); display:block;">
                </div>
                
                <?php if (count($images) > 1): ?>
                <div class="thumbnails" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 10px;">
                    <?php foreach ($images as $img): ?>
                        <img src="<?php echo $img['image_path']; ?>" 
                             alt="Thumbnail" 
                             style="width:100%; height:60px; object-fit:cover; border-radius:6px; cursor:pointer; opacity: 0.7; transition: 0.3s;"
                             onclick="showImage(this.src)"
                             onmouseover="this.style.opacity=1"
                             onmouseout="this.style.opacity=0.7">
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Details -->
            <div class="details-content">
                <span class="badge" style="background: var(--primary-color); color:white; padding: 5px 12px; border-radius:20px; font-size: 0.8rem; margin-bottom: 15px; display: inline-block;">
                    <?php echo ucfirst(str_replace('_', ' ', $apartment['type'])); ?>
                </span>
                <h1 style="margin-bottom: 10px;"><?php echo clean_input($apartment['name']); ?></h1>
                <p style="color: var(--text-light); font-size: 1.1rem; margin-bottom: 25px;">
                    <?php echo clean_input($apartment['short_description']); ?>
                </p>

                <div class="card" style="padding: 25px; margin-bottom: 30px;">
                    <div class="price-box" style="margin-bottom: 20px;">
                        <span style="font-size: 2rem; font-weight: bold; color: var(--primary-color);">
                            <?php echo format_price($apartment['price_per_night']); ?>
                        </span>
                        <span style="color: var(--text-light);">/ night</span>
                        
                        <?php if ($apartment['price_per_month']): ?>
                        <div style="margin-top: 5px; color: var(--text-light); font-size: 0.9rem;">
                            Monthly Rate: <strong><?php echo format_price($apartment['price_per_month']); ?></strong>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="meta-grid" style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-bed" style="color: var(--primary-color);"></i>
                            <span><?php echo $apartment['bedrooms']; ?> Bedrooms</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-bath" style="color: var(--primary-color);"></i>
                            <span><?php echo $apartment['bathrooms']; ?> Bathrooms</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-vector-square" style="color: var(--primary-color);"></i>
                            <span><?php echo $apartment['area_sqm']; ?> m²</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-users" style="color: var(--primary-color);"></i>
                            <span>Up to <?php echo $apartment['max_guests']; ?> Guests</span>
                        </div>
                    </div>
                </div>

                <a href="/booking.php?apartment_id=<?php echo $apartment['id']; ?>" class="btn btn-primary btn-lg" style="width: 100%; padding: 18px;">
                    Book This Apartment
                </a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid grid-3-2">
            <div>
                <h2 style="margin-bottom: 20px;">Detailed Description</h2>
                <div class="content" style="line-height: 1.8; color: var(--text-color);">
                    <?php echo nl2br(clean_input($apartment['description'])); ?>
                </div>

                <h2 style="margin-top: 40px; margin-bottom: 20px;">Amenities & Features</h2>
                <div class="features-list" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 15px;">
                    <?php foreach ($features as $feature): ?>
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <i class="fas fa-check-circle" style="color: #27ae60;"></i>
                            <span><?php echo clean_input($feature); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <aside>
                <div class="card" style="padding: 25px; position: sticky; top: 100px;">
                    <h3 style="margin-bottom: 15px;">Quick Inquiry</h3>
                    <p style="font-size: 0.9rem; color: var(--text-light); margin-bottom: 20px;">
                        Have questions about this unit? Send us a message!
                    </p>
                    <form action="/api/contact.php" method="POST">
                        <input type="hidden" name="subject" value="Inquiry: <?php echo clean_input($apartment['name']); ?>">
                        <div class="form-group">
                            <input type="text" name="name" class="form-input" placeholder="Your Name" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" class="form-input" placeholder="Your Email" required>
                        </div>
                        <div class="form-group">
                            <textarea name="message" class="form-input" placeholder="Your Message" rows="4" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Inquiry</button>
                    </form>
                    
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee; text-align: center;">
                        <p style="font-size: 0.85rem; margin-bottom: 10px;">Or contact us via WhatsApp:</p>
                        <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>" class="btn" style="background: #25d366; color: white; width: 100%;">
                            <i class="fab fa-whatsapp"></i> Chat with Us
                        </a>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</section>

<script>
function showImage(src) {
    document.getElementById('current-image').src = src;
}
</script>

<?php require_once '../includes/footer.php'; ?>
