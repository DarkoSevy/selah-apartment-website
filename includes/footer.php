    </main>
    
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3><?php echo SITE_NAME; ?></h3>
                    <p>Modern, fully-furnished apartments in the heart of Nyarugunga, Kigali. Your perfect home for short and long-term stays.</p>
                    <div class="social-links">
                        <?php if (FACEBOOK_URL): ?>
                        <a href="<?php echo FACEBOOK_URL; ?>" target="_blank" rel="noopener" class="social-link">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (INSTAGRAM_URL): ?>
                        <a href="<?php echo INSTAGRAM_URL; ?>" target="_blank" rel="noopener" class="social-link">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <?php endif; ?>
                        
                        <?php if (TWITTER_URL): ?>
                        <a href="<?php echo TWITTER_URL; ?>" target="_blank" rel="noopener" class="social-link">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <?php endif; ?>
                        
                        <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>" target="_blank" rel="noopener" class="social-link">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <div class="footer-links">
                        <a href="/index.php">Home</a>
                        <a href="/apartments.php">Apartments</a>
                        <a href="/amenities.php">Amenities</a>
                        <a href="/gallery.php">Gallery</a>
                        <a href="/location.php">Location</a>
                        <a href="/contact.php">Contact Us</a>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Contact Info</h3>
                    <div class="footer-links">
                        <div style="margin-bottom: 15px;">
                            <i class="fas fa-map-marker-alt" style="margin-right: 8px; color: var(--secondary-color);"></i>
                            <?php echo BUSINESS_ADDRESS; ?>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <i class="fas fa-phone" style="margin-right: 8px; color: var(--secondary-color);"></i>
                            <a href="tel:<?php echo str_replace(' ', '', CONTACT_PHONE); ?>"><?php echo CONTACT_PHONE; ?></a>
                        </div>
                        <div style="margin-bottom: 15px;">
                            <i class="fas fa-envelope" style="margin-right: 8px; color: var(--secondary-color);"></i>
                            <a href="mailto:<?php echo SITE_EMAIL; ?>"><?php echo SITE_EMAIL; ?></a>
                        </div>
                        <div>
                            <i class="fas fa-clock" style="margin-right: 8px; color: var(--secondary-color);"></i>
                            <?php echo BUSINESS_HOURS; ?>
                        </div>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Legal</h3>
                    <div class="footer-links">
                        <a href="/privacy.php">Privacy Policy</a>
                        <a href="/terms.php">Terms & Conditions</a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                <p>Designed & Developed with <i class="fas fa-heart" style="color: #e74c3c;"></i></p>
            </div>
        </div>
    </footer>
    
    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/<?php echo WHATSAPP_NUMBER; ?>?text=Hello,%20I%20would%20like%20to%20inquire%20about%20your%20apartments" 
       target="_blank" 
       rel="noopener"
       class="whatsapp-float"
       aria-label="Contact us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
    </a>
    
    <style>
        .whatsapp-float {
            position: fixed;
            bottom: 30px;
            left: 30px; /* Changed from right to left */
            width: 60px;
            height: 60px;
            background: #25D366;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 4px 12px rgba(37, 211, 102, 0.4);
            z-index: 999;
            transition: all 0.3s ease;
        }
        
        .whatsapp-float:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.6);
        }
        
        @media (max-width: 768px) {
            .whatsapp-float {
                width: 50px;
                height: 50px;
                font-size: 24px;
                bottom: 20px;
                left: 20px; /* Changed from right to left */
            }
        }
    </style>
    
    <!-- Scripts -->
    <script src="/assets/js/main.js"></script>
    
    <!-- Tawk.to Live Chat Widget -->
    <!--
        IMPORTANT: Replace the placeholder IDs below with your actual Tawk.to widget ID
        
        To get your widget ID:
        1. Sign up at https://www.tawk.to/ (100% free)
        2. Add a new property for your website
        3. Go to: Administration → Channels → Chat Widget
        4. Copy the widget code and replace the IDs below
        
        Features enabled:
        - Live chat with mobile app notifications
        - Automated responses when offline
        - Multi-language support (auto-detect visitor language)
        - Lead capture forms
        - Visitor tracking and page history
        - Customizable appearance
    -->
    <script type="text/javascript">
        var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
        (function(){
            var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
            s1.async=true;
            s1.src='https://embed.tawk.to/696e4717683679197f440745/1jfbcbe5d';
            s1.charset='UTF-8';
            s1.setAttribute('crossorigin','*');
            s0.parentNode.insertBefore(s1,s0);
        })();
        
        // Optional: Customize widget appearance to match your brand
        Tawk_API.onLoad = function(){
            // Set custom color (matches website secondary color)
            Tawk_API.setAttributes({
                'name' : '', // Will be filled by visitor
                'email' : '',
                'hash' : ''
            }, function(error){});
            
            // Hide widget on specific pages (optional)
            // Tawk_API.hideWidget();
        };
        
        // Optional: Track page views
        Tawk_API.onChatMaximized = function(){
            // Analytics tracking when chat is opened
            console.log('Chat maximized');
        };
    </script>
    
    <?php if (isset($extra_scripts)): ?>
        <?php echo $extra_scripts; ?>
    <?php endif; ?>
</body>
</html>
