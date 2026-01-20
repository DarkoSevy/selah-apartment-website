<?php
$page_title = 'Our Amenities';
require_once '../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Our Amenities</h1>
            <p>Everything you need for a comfortable and convenient stay</p>
        </div>
        
        <div class="features-grid">
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-wifi"></i>
                </div>
                <h3 class="feature-title">High-Speed Internet</h3>
                <p class="feature-description">
                    Complimentary high-speed Wi-Fi throughout the building for work and entertainment. Reliable connectivity for all your devices.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3 class="feature-title">Secure Parking</h3>
                <p class="feature-description">
                    Covered parking spaces available for all residents. 24/7 security surveillance keeps your vehicle safe.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3 class="feature-title">24/7 Security</h3>
                <p class="feature-description">
                    Professional security personnel on-site around the clock. CCTV monitoring ensures your peace of mind.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-broom"></i>
                </div>
                <h3 class="feature-title">Housekeeping</h3>
                <p class="feature-description">
                    Regular cleaning services to maintain your apartment in pristine condition. Linen changes and fresh towels included.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-snowflake"></i>
                </div>
                <h3 class="feature-title">Air Conditioning</h3>
                <p class="feature-description">
                    All apartments feature modern air conditioning systems for your comfort throughout the year.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-utensils"></i>
                </div>
                <h3 class="feature-title">Fully Equipped Kitchen</h3>
                <p class="feature-description">
                    Modern kitchens with refrigerator, stove, microwave, and all essential cookware and utensils.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-tv"></i>
                </div>
                <h3 class="feature-title">Entertainment</h3>
                <p class="feature-description">
                    Smart TVs with cable channels in all apartments. Streaming services compatible.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-water"></i>
                </div>
                <h3 class="feature-title">24/7 Water Supply</h3>
                <p class="feature-description">
                    Uninterrupted water supply with backup systems. Hot and cold water available at all times.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="feature-title">Backup Generator</h3>
                <p class="feature-description">
                    Power backup system ensures electricity during outages. Never worry about power interruptions.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-concierge-bell"></i>
                </div>
                <h3 class="feature-title">24/7 Concierge</h3>
                <p class="feature-description">
                    Our friendly staff is always available to assist with your needs and recommendations.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-dumbbell"></i>
                </div>
                <h3 class="feature-title">Fitness Center</h3>
                <p class="feature-description">
                    Access to a well-equipped fitness center with modern exercise equipment.
                </p>
            </div>
            
            <div class="feature-item">
                <div class="feature-icon">
                    <i class="fas fa-shopping-basket"></i>
                </div>
                <h3 class="feature-title">Nearby Shopping</h3>
                <p class="feature-description">
                    Walking distance to supermarkets, restaurants, and shopping centers for your convenience.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section" style="background-color: var(--light-bg);">
    <div class="container text-center">
        <h2>Ready to Experience Premium Living?</h2>
        <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 30px;">
            Book your apartment today and enjoy all these amazing amenities
        </p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="/apartments.php" class="btn btn-primary">View Apartments</a>
            <a href="/booking.php" class="btn btn-secondary">Book Now</a>
            <a href="/contact.php" class="btn btn-outline">Contact Us</a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
