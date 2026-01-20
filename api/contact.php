<?php
/**
 * Contact Form API Handler
 */
require_once dirname(__DIR__) . '/includes/config.php';

header('Content-Type: application/json');

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Verify CSRF token
if (!isset($_POST['csrf_token']) || !verify_csrf_token($_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid security token']);
    exit;
}

// Rate limiting
$ip = get_client_ip();
if (!check_rate_limit('contact_form_' . $ip, CONTACT_FORM_RATE_LIMIT)) {
    http_response_code(429);
    echo json_encode(['success' => false, 'message' => 'Too many requests. Please try again later.']);
    exit;
}

// Get and validate input
$name = isset($_POST['name']) ? clean_input($_POST['name']) : '';
$email = isset($_POST['email']) ? clean_input($_POST['email']) : '';
$phone = isset($_POST['phone']) ? clean_input($_POST['phone']) : '';
$subject = isset($_POST['subject']) ? clean_input($_POST['subject']) : 'General Inquiry';
$message = isset($_POST['message']) ? clean_input($_POST['message']) : '';
$inquiry_type = isset($_POST['inquiry_type']) ? clean_input($_POST['inquiry_type']) : 'general';

// Validation errors
$errors = [];

if (empty($name) || strlen($name) < 2) {
    $errors[] = 'Please enter your full name';
}

if (empty($email) || !validate_email($email)) {
    $errors[] = 'Please enter a valid email address';
}

if (!empty($phone) && !validate_phone($phone)) {
    $errors[] = 'Please enter a valid phone number';
}

if (empty($message) || strlen($message) < 10) {
    $errors[] = 'Please enter a message (minimum 10 characters)';
}

if (!empty($errors)) {
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit;
}

// Insert into database
try {
    $data = [
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'subject' => $subject,
        'message' => $message,
        'inquiry_type' => $inquiry_type,
        'ip_address' => $ip,
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
        'status' => 'new'
    ];
    
    $inquiry_id = $db->insert('inquiries', $data);
    
    if ($inquiry_id) {
        // Send email notification to admin
        $email_subject = "New Contact Inquiry: " . $subject;
        $email_message = "
            <h2>New Contact Inquiry</h2>
            <p><strong>From:</strong> {$name}</p>
            <p><strong>Email:</strong> {$email}</p>
            <p><strong>Phone:</strong> {$phone}</p>
            <p><strong>Subject:</strong> {$subject}</p>
            <p><strong>Type:</strong> " . ucfirst(str_replace('_', ' ', $inquiry_type)) . "</p>
            <hr>
            <p><strong>Message:</strong></p>
            <p>" . nl2br($message) . "</p>
            <hr>
            <p><small>Inquiry ID: #{$inquiry_id} | IP: {$ip}</small></p>
        ";
        
        send_email(SITE_EMAIL, $email_subject, $email_message);
        
        // Send auto-reply to customer
        $customer_email_message = "
            <h2>Thank You for Contacting Us!</h2>
            <p>Dear {$name},</p>
            <p>We have received your inquiry and will get back to you as soon as possible.</p>
            <p><strong>Your Message:</strong></p>
            <p>" . nl2br($message) . "</p>
            <hr>
            <p>If you need immediate assistance, please contact us at:</p>
            <p>Phone: " . CONTACT_PHONE . "</p>
            <p>WhatsApp: <a href='https://wa.me/" . WHATSAPP_NUMBER . "'>Click here to chat</a></p>
        ";
        
        send_email($email, "Thank You for Contacting " . SITE_NAME, $customer_email_message);
        
        // Log activity
        log_activity("New contact inquiry from {$name} ({$email})");
        
        echo json_encode([
            'success' => true,
            'message' => 'Thank you! Your message has been sent successfully. We will get back to you soon.'
        ]);
    } else {
        throw new Exception('Failed to save inquiry');
    }
} catch (Exception $e) {
    log_activity("Contact form error: " . $e->getMessage(), 'ERROR');
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred. Please try again or contact us directly.'
    ]);
}
