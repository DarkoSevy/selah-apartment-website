<?php
$page_title = 'Privacy Policy';
require_once '../includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-title">
            <h1>Privacy Policy</h1>
            <p>Your privacy is important to us. This policy outlines how we handle your data.</p>
        </div>

        <div class="card" style="padding: 40px; max-width: 800px; margin: 0 auto;">
            <div class="content" style="line-height:1.8; color: var(--text-color);">
                <h3>1. Information We Collect</h3>
                <p>We collect information you provide directly to us through our website, including when you book an apartment, contact us via forms, or sign up for our services.</p>
                <ul>
                    <li>Contact information (name, email, phone number)</li>
                    <li>Booking details (dates, guest count)</li>
                    <li>Communication history</li>
                </ul>

                <h3 style="margin-top: 30px;">2. How We Use Your Information</h3>
                <p>We use the information we collect to:</p>
                <ul>
                    <li>Process and confirm your bookings</li>
                    <li>Respond to your inquiries and support requests</li>
                    <li>Send important announcements and updates</li>
                    <li>Improve our services and website user experience</li>
                </ul>

                <h3 style="margin-top: 30px;">3. Data Security</h3>
                <p>Selah Apartment implements robust security measures to protect your personal information from unauthorized access, alteration, disclosure, or destruction. We use industry-standard encryption and security protocols.</p>

                <h3 style="margin-top: 30px;">4. Third-Party Services</h3>
                <p>We do not sell or trade your personal information to outside parties. We may share information with trusted third-party service providers who assist us in operating our website and conducting our business, provided they agree to keep this information confidential.</p>

                <h3 style="margin-top: 30px;">5. Cookies</h3>
                <p>Our website uses cookies to enhance your browsing experience. You can choose to disable cookies through your browser settings, though this may affect some functionality of the site.</p>

                <h3 style="margin-top: 30px;">6. Contact Us</h3>
                <p>If you have any questions about this Privacy Policy, please contact us at:</p>
                <p><strong>Email:</strong> <?php echo SITE_EMAIL; ?><br>
                <strong>Phone:</strong> <?php echo CONTACT_PHONE; ?><br>
                <strong>Address:</strong> <?php echo BUSINESS_ADDRESS; ?></p>
            </div>
        </div>
    </div>
</section>

<?php require_once '../includes/footer.php'; ?>
