<?php
$page_title = 'Contact Us';
require_once '../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Contact Us</h1>
            <p>We'd love to hear from you. Get in touch with us today!</p>
        </div>
        
        <!-- Contact Information -->
        <div class="contact-info">
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <h3 class="contact-title">Call Us</h3>
                <p class="contact-value">
                    <a href="tel:<?php echo str_replace(' ', '', CONTACT_PHONE); ?>">
                        <?php echo CONTACT_PHONE; ?>
                    </a>
                </p>
                <p style="color: var(--text-light); font-size: 0.9rem; margin-top: 5px;">
                    <?php echo BUSINESS_HOURS; ?>
                </p>
            </div>
            
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fab fa-whatsapp"></i>
                </div>
                <h3 class="contact-title">WhatsApp</h3>
                <p class="contact-value">
                    <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=Hello,%20I%20would%20like%20to%20inquire%20about%20your%20apartments" 
                       target="_blank" rel="noopener">
                        <?php echo CONTACT_PHONE; ?>
                    </a>
                </p>
                <p style="color: var(--text-light); font-size: 0.9rem; margin-top: 5px;">
                    Chat with us instantly
                </p>
            </div>
            
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3 class="contact-title">Email Us</h3>
                <p class="contact-value">
                    <a href="mailto:<?php echo SITE_EMAIL; ?>">
                        <?php echo SITE_EMAIL; ?>
                    </a>
                </p>
                <p style="color: var(--text-light); font-size: 0.9rem; margin-top: 5px;">
                    We'll respond within 24 hours
                </p>
            </div>
            
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="contact-title">Visit Us</h3>
                <p class="contact-value">
                    <?php echo BUSINESS_ADDRESS; ?>
                </p>
                <p style="color: var(--text-light); font-size: 0.9rem; margin-top: 5px;">
                    <a href="/location.php">View on map</a>
                </p>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div style="max-width: 800px; margin: 0 auto;">
            <div style="background: var(--light-bg); padding: 40px; border-radius: var(--border-radius);">
                <h2 style="margin-bottom: 10px;">Send us a Message</h2>
                <p style="color: var(--text-light); margin-bottom: 30px;">
                    Fill out the form below and we'll get back to you as soon as possible
                </p>
                
                <form id="contactForm" data-validate>
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    
                    <div class="form-group">
                        <label class="form-label">Your Name *</label>
                        <input type="text" name="name" class="form-input" required 
                               placeholder="Enter your full name">
                    </div>
                    
                    <div class="grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email" class="form-input" required 
                                   placeholder="your@email.com">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="tel" name="phone" class="form-input" 
                                   placeholder="+250 788 123 456">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Subject *</label>
                        <input type="text" name="subject" class="form-input" required 
                               placeholder="What is this regarding?">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Inquiry Type</label>
                        <select name="inquiry_type" class="form-select">
                            <option value="general">General Inquiry</option>
                            <option value="booking">Booking Inquiry</option>
                            <option value="complaint">Complaint</option>
                            <option value="suggestion">Suggestion</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Your Message *</label>
                        <textarea name="message" class="form-textarea" required 
                                  placeholder="Tell us more about your inquiry..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                    
                    <p style="text-align: center; color: var(--text-light); font-size: 0.9rem; margin-top: 15px;">
                        By submitting this form, you agree to our <a href="/privacy.php">Privacy Policy</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
// Contact form AJAX submission is handled in main.js
</script>

<?php require_once '../includes/footer.php'; ?>
