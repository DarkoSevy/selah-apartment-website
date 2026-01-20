<?php
$page_title = 'Book Now';
require_once '../includes/header.php';

// Get apartment if specified
$selected_apartment = null;
if (isset($_GET['apartment_id'])) {
    $apartment_id = (int)$_GET['apartment_id'];
    try {
        $db->prepare("SELECT * FROM apartments WHERE id = :id AND is_available = 1 LIMIT 1");
        $db->bind(':id', $apartment_id);
        $selected_apartment = $db->fetch();
    } catch (Exception $e) {
        $selected_apartment = null;
    }
}

// Get all available apartments
try {
    $db->prepare("SELECT id, name, price_per_night FROM apartments WHERE is_available = 1 ORDER BY sort_order ASC");
    $available_apartments = $db->fetchAll();
} catch (Exception $e) {
    $available_apartments = [];
}
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Book Your Stay</h1>
            <p>Reserve your perfect apartment today</p>
        </div>
        
        <div style="max-width: 900px; margin: 0 auto;">
            <?php if ($selected_apartment): ?>
            <div class="alert alert-info" style="margin-bottom: 30px;">
                <i class="fas fa-info-circle"></i>
                You are booking: <strong><?php echo clean_input($selected_apartment['name']); ?></strong>
            </div>
            <?php endif; ?>
            
            <div style="background: var(--light-bg); padding: 40px; border-radius: var(--border-radius);">
                <h2 style="margin-bottom: 10px;">Reservation Details</h2>
                <p style="color: var(--text-light); margin-bottom: 30px;">
                    Fill out the form below to make a reservation. We'll confirm your booking within 24 hours.
                </p>
                
                <form id="bookingForm" data-validate>
                    <input type="hidden" name="csrf_token" value="<?php echo get_csrf_token(); ?>">
                    <?php if ($selected_apartment): ?>
                    <input type="hidden" name="apartment_id" value="<?php echo $selected_apartment['id']; ?>">
                    <?php endif; ?>
                    
                    <!-- Personal Information -->
                    <h3 style="margin-bottom: 20px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">
                        <i class="fas fa-user"></i> Personal Information
                    </h3>
                    
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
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
                            <label class="form-label">Phone Number *</label>
                            <input type="tel" name="phone" class="form-input" required 
                                   placeholder="+250 788 123 456">
                        </div>
                    </div>
                    
                    <!-- Booking Details -->
                    <h3 style="margin: 30px 0 20px; border-bottom: 2px solid var(--border-color); padding-bottom: 10px;">
                        <i class="fas fa-calendar"></i> Booking Details
                    </h3>
                    
                    <?php if (!$selected_apartment && !empty($available_apartments)): ?>
                    <div class="form-group">
                        <label class="form-label">Select Apartment *</label>
                        <select name="apartment_id" class="form-select" required>
                            <option value="">Choose an apartment...</option>
                            <?php foreach ($available_apartments as $apt): ?>
                            <option value="<?php echo $apt['id']; ?>">
                                <?php echo clean_input($apt['name']); ?> 
                                (<?php echo format_price($apt['price_per_night']); ?> / night)
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div class="grid grid-2">
                        <div class="form-group">
                            <label class="form-label">Check-In Date *</label>
                            <input type="date" name="check_in" class="form-input" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Check-Out Date *</label>
                            <input type="date" name="check_out" class="form-input" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Number of Guests *</label>
                        <select name="guests" class="form-select" required>
                            <option value="">Select number of guests...</option>
                            <option value="1">1 Guest</option>
                            <option value="2">2 Guests</option>
                            <option value="3">3 Guests</option>
                            <option value="4">4 Guests</option>
                            <option value="5">5 Guests</option>
                            <option value="6">6+ Guests</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Special Requests</label>
                        <textarea name="special_requests" class="form-textarea" 
                                  placeholder="Any special requests or requirements? (e.g., early check-in, extra bedding, etc.)"
                                  style="min-height: 100px;"></textarea>
                    </div>
                    
                    <!-- Terms -->
                    <div style="background: var(--white); padding: 20px; border-radius: var(--border-radius); margin: 30px 0;">
                        <h4 style="margin-bottom: 15px;">
                            <i class="fas fa-file-contract"></i> Booking Terms
                        </h4>
                        <ul style="list-style: disc; padding-left: 25px; color: var(--text-color);">
                            <li style="margin-bottom: 10px;">Reservations are subject to availability confirmation</li>
                            <li style="margin-bottom: 10px;">Check-in time: 2:00 PM | Check-out time: 11:00 AM</li>
                            <li style="margin-bottom: 10px;">Valid ID required at check-in</li>
                            <li style="margin-bottom: 10px;">Cancellation policy applies as per our terms</li>
                            <li style="margin-bottom: 10px;">Full payment required upon confirmation</li>
                        </ul>
                    </div>
                    
                    <div style="background: var(--white); padding: 20px; border-radius: var(--border-radius); margin-bottom: 25px;">
                        <label style="display: flex; align-items: start; cursor: pointer;">
                            <input type="checkbox" required style="margin-top: 4px; margin-right: 10px;">
                            <span>
                                I agree to the <a href="/terms.php" target="_blank">Terms & Conditions</a> and 
                                <a href="/privacy.php" target="_blank">Privacy Policy</a> *
                            </span>
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 18px; font-size: 1.1rem;">
                        <i class="fas fa-check-circle"></i> Submit Booking Request
                    </button>
                    
                    <p style="text-align: center; color: var(--text-light); margin-top: 20px;">
                        Need help? 
                        <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>" target="_blank">
                            <i class="fab fa-whatsapp"></i> Chat with us on WhatsApp
                        </a> or 
                        <a href="tel:<?php echo str_replace(' ', '', CONTACT_PHONE); ?>">
                            <i class="fas fa-phone"></i> call us
                        </a>
                    </p>
                </form>
            </div>
            
            <!-- Why Book Direct -->
            <div style="margin-top: 50px;">
                <h3 style="text-align: center; margin-bottom: 30px;">Why Book Directly With Us?</h3>
                <div class="grid grid-3">
                    <div style="text-align: center; padding: 20px;">
                        <i class="fas fa-tag" style="font-size: 2.5rem; color: var(--secondary-color); margin-bottom: 15px;"></i>
                        <h4>Best Price Guarantee</h4>
                        <p style="color: var(--text-light); font-size: 0.95rem;">
                            Get the lowest rates when you book directly with us
                        </p>
                    </div>
                    
                    <div style="text-align: center; padding: 20px;">
                        <i class="fas fa-headset" style="font-size: 2.5rem; color: var(--secondary-color); margin-bottom: 15px;"></i>
                        <h4>24/7 Support</h4>
                        <p style="color: var(--text-light); font-size: 0.95rem;">
                            Direct access to our team for any assistance you need
                        </p>
                    </div>
                    
                    <div style="text-align: center; padding: 20px;">
                        <i class="fas fa-calendar-check" style="font-size: 2.5rem; color: var(--secondary-color); margin-bottom: 15px;"></i>
                        <h4>Flexible Options</h4>
                        <p style="color: var(--text-light); font-size: 0.95rem;">
                            More flexibility with dates and special requests
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// Booking form handling is in main.js
// Additional validation for dates
document.addEventListener('DOMContentLoaded', function() {
    const checkInInput = document.querySelector('[name="check_in"]');
    const checkOutInput = document.querySelector('[name="check_out"]');
    
    if (checkInInput && checkOutInput) {
        // Set minimum date to today
        const today = new Date().toISOString().split('T')[0];
        checkInInput.setAttribute('min', today);
        
        // Update check-out minimum when check-in changes
        checkInInput.addEventListener('change', function() {
            const checkInDate = new Date(this.value);
            checkInDate.setDate(checkInDate.getDate() + 1);
            checkOutInput.setAttribute('min', checkInDate.toISOString().split('T')[0]);
            
            // Clear check-out if it's before new minimum
            if (checkOutInput.value && new Date(checkOutInput.value) <= new Date(this.value)) {
                checkOutInput.value = '';
            }
        });
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
