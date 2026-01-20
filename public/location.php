<?php
$page_title = 'Our Location';
require_once '../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Our Location</h1>
            <p>Conveniently located in Nyarugunga, Kigali</p>
        </div>
        
        <!-- Map Container -->
        <div class="map-container" style="margin-bottom: 50px;">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15950.123456789!2d30.1262!3d-1.9706!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMcKwNTgnMTQuMiJTIDMwwrAwNyczNCwzIkU!5e0!3m2!1sen!2srw!4v1234567890" 
                width="100%" 
                height="450" 
                style="border:0;" 
                allowfullscreen="" 
                loading="lazy" 
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>
        
        <!-- Address Information -->
        <div class="grid grid-3">
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="contact-title">Address</h3>
                <p class="contact-value">
                    <?php echo BUSINESS_ADDRESS; ?>
                </p>
            </div>
            
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3 class="contact-title">Phone</h3>
                <p class="contact-value">
                    <a href="tel:<?php echo str_replace([' ', '+'], '', CONTACT_PHONE); ?>">
                        <?php echo CONTACT_PHONE; ?>
                    </a>
                </p>
            </div>
            
            <div class="contact-icon">
                <div class="contact-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3 class="contact-title">Office Hours</h3>
                <p class="contact-value">
                    <?php echo BUSINESS_HOURS; ?>
                </p>
            </div>
        </div>
        
        <!-- Nearby Places -->
        <div style="margin-top: 60px;">
            <h2 style="text-align: center; margin-bottom: 40px;">Nearby Attractions</h2>
            <div class="grid grid-2">
                <div class="card">
                    <div class="card-content">
                        <h3 class="card-title"><i class="fas fa-shopping-cart"></i> Shopping Centers</h3>
                        <ul style="list-style: disc; margin-left: 20px; color: var(--text-light);">
                            <li>Nakumatt (5 minutes)</li>
                            <li>Simba Supermarket (7 minutes)</li>
                            <li>Kigali Heights (15 minutes)</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-content">
                        <h3 class="card-title"><i class="fas fa-utensils"></i> Restaurants & Cafes</h3>
                        <ul style="list-style: disc; margin-left: 20px; color: var(--text-light);">
                            <li>Local restaurants (3-5 minutes)</li>
                            <li>Fast food outlets (5 minutes)</li>
                            <li>Fine dining (10-15 minutes to city center)</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-content">
                        <h3 class="card-title"><i class="fas fa-bus"></i> Transport</h3>
                        <ul style="list-style: disc; margin-left: 20px; color: var(--text-light);">
                            <li>Bus stop (2 minutes walk)</li>
                            <li>Taxi stand nearby</li>
                            <li>Direct routes to city center</li>
                        </ul>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-content">
                        <h3 class="card-title"><i class="fas fa-heartbeat"></i> Essential Services</h3>
                        <ul style="list-style: disc; margin-left: 20px; color: var(--text-light);">
                            <li>Healthcare facilities (5 minutes)</li>
                            <li>Banks & ATMs (5 minutes)</li>
                            <li>Pharmacies (3 minutes)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section" style="background-color: var(--light-bg);">
    <div class="container text-center">
        <h2>Perfect Location, Premium Comfort</h2>
        <p style="font-size: 1.2rem; color: var(--text-light); margin-bottom: 30px;">
            Experience the convenience of our prime Nyarugunga location
        </p>
        <div style="display: flex; gap: 20px; justify-content: center; flex-wrap: wrap;">
            <a href="/apartments.php" class="btn btn-primary">View Apartments</a>
            <a href="/contact.php" class="btn btn-secondary">Schedule a Visit</a>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
