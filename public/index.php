<?php
$page_title = 'Home';
require_once '../includes/header.php';

// Get featured apartments
try {
    $db->prepare("
        SELECT a.*, 
               (SELECT image_path FROM apartment_images WHERE apartment_id = a.id AND is_primary = 1 LIMIT 1) as primary_image,
               (SELECT COUNT(*) FROM apartment_images WHERE apartment_id = a.id) as image_count
        FROM apartments a
        WHERE a.is_featured = 1 AND a.is_available = 1
        ORDER BY a.sort_order ASC
        LIMIT 3
    ");
    $featured_apartments = $db->fetchAll();
} catch (Exception $e) {
    $featured_apartments = [];
}
?>

<!-- Hero Section with Premium Slideshow -->
<section class="hero">
    <!-- Slideshow Images with Captions -->
    <div class="hero-slideshow">
        <div class="hero-slide active" style="background-image: url('/assets/images/apartment-1.jpg');">
            <div class="slide-caption">
                <h3>Modern Living Room</h3>
                <p>Spacious & Contemporary Design</p>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('/assets/images/apartment-2.jpg');">
            <div class="slide-caption">
                <h3>Family Suite</h3>
                <p>Open-Plan Living & Dining</p>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('/assets/images/apartment-3.jpg');">
            <div class="slide-caption">
                <h3>Master Bedroom</h3>
                <p>Luxury & Comfort Combined</p>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('/assets/images/apartment-4.jpg');">
            <div class="slide-caption">
                <h3>Modern Kitchen</h3>
                <p>Fully Equipped & Stylish</p>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('/assets/images/apartment-5.jpg');">
            <div class="slide-caption">
                <h3>Private Balcony</h3>
                <p>Stunning City Views</p>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('/assets/images/apartment-6.jpg');">
            <div class="slide-caption">
                <h3>Spa-Like Bathroom</h3>
                <p>Modern & Luxurious</p>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('/assets/images/apartment-7.jpg');">
            <div class="slide-caption">
                <h3>Building Exterior</h3>
                <p>Contemporary Architecture</p>
            </div>
        </div>
        <div class="hero-slide" style="background-image: url('/assets/images/apartment-8.jpg');">
            <div class="slide-caption">
                <h3>Fitness Center</h3>
                <p>Stay Active & Healthy</p>
            </div>
        </div>
    </div>
    
    <!-- Dark Overlay -->
    <div class="hero-overlay"></div>
    
    <!-- Navigation Arrows -->
    <button class="hero-arrow hero-arrow-left" onclick="changeSlide(-1)" aria-label="Previous slide">
        <i class="fas fa-chevron-left"></i>
    </button>
    <button class="hero-arrow hero-arrow-right" onclick="changeSlide(1)" aria-label="Next slide">
        <i class="fas fa-chevron-right"></i>
    </button>
    
    <!-- Pause/Play Button -->
    <button class="hero-pause-btn" onclick="togglePause()" aria-label="Pause slideshow" id="pauseBtn">
        <i class="fas fa-pause"></i>
    </button>
    
    <!-- Hero Content -->
    <div class="hero-content">
        <h1>Welcome to <?php echo SITE_NAME; ?></h1>
        <p>Modern, Fully-Furnished Apartments in Nyarugunga, Kigali</p>
        <div class="hero-buttons">
            <a href="/apartments.php" class="btn btn-primary">View Apartments</a>
            <a href="/booking.php" class="btn btn-secondary">Book Now</a>
            <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=Hello,%20I%20would%20like%20to%20inquire%20about%20your%20apartments" 
               target="_blank" 
               class="btn btn-whatsapp">
                <i class="fab fa-whatsapp"></i> WhatsApp Us
            </a>
        </div>
    </div>
    
    <!-- Slideshow Navigation Dots -->
    <div class="hero-dots">
        <span class="dot active" onclick="currentSlide(1)"></span>
        <span class="dot" onclick="currentSlide(2)"></span>
        <span class="dot" onclick="currentSlide(3)"></span>
        <span class="dot" onclick="currentSlide(4)"></span>
        <span class="dot" onclick="currentSlide(5)"></span>
        <span class="dot" onclick="currentSlide(6)"></span>
        <span class="dot" onclick="currentSlide(7)"></span>
        <span class="dot" onclick="currentSlide(8)"></span>
    </div>
</section>

<!-- Featured Apartments -->
<section class="section">
    <div class="container">
        <div class="section-title">
            <h2>Featured Apartments</h2>
            <p>Discover our most popular and luxurious apartment options</p>
        </div>
        
        <?php if (!empty($featured_apartments)): ?>
        <div class="grid grid-3">
            <?php foreach ($featured_apartments as $apartment): ?>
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
                    </div>
                    
                    <div class="card-price">
                        <?php echo format_price($apartment['price_per_night']); ?>
                        <span class="price-label">/ night</span>
                    </div>
                    
                    <a href="/apartment-detail.php?id=<?php echo $apartment['id']; ?>" class="btn btn-primary" style="width: 100%;">
                        View Details
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="text-center">No featured apartments available at the moment.</p>
        <?php endif; ?>
        
        <div class="text-center mt-3">
            <a href="/apartments.php" class="btn btn-outline">View All Apartments</a>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="section" style="background-color: var(--light-bg);">
    <div class="container">
        <div class="section-title">
            <h2>Why Choose Selah Apartment?</h2>
            <p>Experience comfort, convenience, and quality service</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-key"></i>
                </div>
                <h3 class="feature-title">Fully Furnished</h3>
                <p class="feature-description">
                    Move in ready with modern furniture, appliances, and all essentials included
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">24/7 Security</h3>
                <p class="feature-description">
                    Professional security personnel and CCTV surveillance for your peace of mind
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="feature-title">Prime Location</h3>
                <p class="feature-description">
                    Located in Nyarugunga with easy access to shopping centers, restaurants, and transport
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-wifi"></i>
                </div>
                <h3 class="feature-title">High-Speed Internet</h3>
                <p class="feature-description">
                    Complimentary high-speed Wi-Fi throughout the building for work and entertainment
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3 class="feature-title">Parking Available</h3>
                <p class="feature-description">
                    Secure covered parking spaces available for all residents
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-broom"></i>
                </div>
                <h3 class="feature-title">Cleaning Service</h3>
                <p class="feature-description">
                    Regular cleaning services to keep your apartment spotless and comfortable
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section">
    <div class="container text-center">
        <h2>Ready to Find Your Perfect Apartment?</h2>
        <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 30px;">
            Contact us today to schedule a viewing or make a reservation
        </p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="/booking.php" class="btn btn-primary">Book Online</a>
            <a href="/contact.php" class="btn btn-outline">Contact Us</a>
            <a href="tel:<?php echo str_replace(' ', '', CONTACT_PHONE); ?>" class="btn btn-secondary">
                <i class="fas fa-phone"></i> Call Now
            </a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
