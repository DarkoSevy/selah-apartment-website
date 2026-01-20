<?php
/**
 * Utility Functions
 * Helper functions used throughout the application
 */

/**
 * Sanitize input data
 */
function clean_input($data) {
    if (is_array($data)) {
        return array_map('clean_input', $data);
    }
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Validate email address
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate phone number (Rwanda format)
 */
function validate_phone($phone) {
    $phone = preg_replace('/[^0-9+]/', '', $phone);
    return preg_match('/^(\+?250|0)?[7][0-9]{8}$/', $phone);
}

/**
 * Format phone number for display
 */
function format_phone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    if (strlen($phone) === 9) {
        return '+250 ' . substr($phone, 0, 3) . ' ' . substr($phone, 3, 3) . ' ' . substr($phone, 6);
    } elseif (strlen($phone) === 12) {
        return '+' . substr($phone, 0, 3) . ' ' . substr($phone, 3, 3) . ' ' . substr($phone, 6, 3) . ' ' . substr($phone, 9);
    }
    return $phone;
}

/**
 * Format price with currency
 */
function format_price($amount, $decimals = 0) {
    return number_format($amount, $decimals) . ' ' . CURRENCY_SYMBOL;
}

/**
 * Generate slug from string
 */
function generate_slug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Generate unique filename
 */
function generate_unique_filename($original_name) {
    $extension = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    return uniqid() . '_' . time() . '.' . $extension;
}

/**
 * Validate and upload image
 */
function upload_image($file, $destination_folder, $max_size = MAX_FILE_SIZE) {
    $errors = [];
    
    // Check if file was uploaded
    if (!isset($file['tmp_name']) || empty($file['tmp_name'])) {
        $errors[] = "No file uploaded";
        return ['success' => false, 'errors' => $errors];
    }
    
    // Check file size
    if ($file['size'] > $max_size) {
        $errors[] = "File size exceeds maximum allowed size (" . ($max_size / 1048576) . "MB)";
    }
    
    // Check file type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    if (!in_array($mime_type, ALLOWED_IMAGE_TYPES)) {
        $errors[] = "Invalid file type. Only JPG, PNG, and WebP images are allowed";
    }
    
    // Check file extension
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($extension, ALLOWED_IMAGE_EXTENSIONS)) {
        $errors[] = "Invalid file extension";
    }
    
    if (!empty($errors)) {
        return ['success' => false, 'errors' => $errors];
    }
    
    // Create destination folder if it doesn't exist
    if (!file_exists($destination_folder)) {
        mkdir($destination_folder, 0755, true);
    }
    
    // Generate unique filename
    $filename = generate_unique_filename($file['name']);
    $destination = $destination_folder . '/' . $filename;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Optimize image (optional but recommended)
        optimize_image($destination, $mime_type);
        
        return [
            'success' => true,
            'filename' => $filename,
            'path' => $destination,
            'url' => str_replace(ROOT_PATH . '/public', '', $destination)
        ];
    }
    
    return ['success' => false, 'errors' => ['Failed to upload file']];
}

/**
 * Optimize uploaded image
 */
function optimize_image($file_path, $mime_type) {
    $max_width = 1920;
    $max_height = 1080;
    $quality = 85;
    
    list($width, $height) = getimagesize($file_path);
    
    // Skip if image is already small enough
    if ($width <= $max_width && $height <= $max_height) {
        return;
    }
    
    // Calculate new dimensions
    $ratio = min($max_width / $width, $max_height / $height);
    $new_width = intval($width * $ratio);
    $new_height = intval($height * $ratio);
    
    // Create new image
    $new_image = imagecreatetruecolor($new_width, $new_height);
    
    // Load source image based on type
    switch ($mime_type) {
        case 'image/jpeg':
            $source = imagecreatefromjpeg($file_path);
            break;
        case 'image/png':
            $source = imagecreatefrompng($file_path);
            imagealphablending($new_image, false);
            imagesavealpha($new_image, true);
            break;
        case 'image/webp':
            $source = imagecreatefromwebp($file_path);
            break;
        default:
            return;
    }
    
    // Resize
    imagecopyresampled($new_image, $source, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
    
    // Save optimized image
    switch ($mime_type) {
        case 'image/jpeg':
            imagejpeg($new_image, $file_path, $quality);
            break;
        case 'image/png':
            imagepng($new_image, $file_path, 9);
            break;
        case 'image/webp':
            imagewebp($new_image, $file_path, $quality);
            break;
    }
    
    imagedestroy($source);
    imagedestroy($new_image);
}

/**
 * Delete file safely
 */
function delete_file($file_path) {
    if (file_exists($file_path) && is_file($file_path)) {
        return unlink($file_path);
    }
    return false;
}

/**
 * Get client IP address
 */
function get_client_ip() {
    $ip = '';
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    }
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

/**
 * Send email using PHP mail() or SMTP
 */
function send_email($to, $subject, $message, $from_name = null, $from_email = null) {
    $from_name = $from_name ?? SITE_NAME;
    $from_email = $from_email ?? SITE_EMAIL;
    
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: {$from_name} <{$from_email}>" . "\r\n";
    $headers .= "Reply-To: {$from_email}" . "\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();
    
    // Wrap message in HTML template
    $html_message = email_template($message, $subject);
    
    if (SMTP_ENABLED) {
        return send_smtp_email($to, $subject, $html_message, $from_email, $from_name);
    }
    
    return mail($to, $subject, $html_message, $headers);
}

/**
 * Send email via SMTP (requires PHPMailer or similar)
 */
function send_smtp_email($to, $subject, $message, $from_email, $from_name) {
    // This is a placeholder - implement with PHPMailer if needed
    // For production, consider using PHPMailer library
    return mail($to, $subject, $message, "From: {$from_name} <{$from_email}>");
}

/**
 * Email HTML template
 */
function email_template($content, $title = '') {
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php echo $title; ?></title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; margin: 0; padding: 0; }
            .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
            .header { background: #2c3e50; color: #ffffff; padding: 30px 20px; text-align: center; }
            .header h1 { margin: 0; font-size: 24px; }
            .content { padding: 30px 20px; }
            .footer { background: #ecf0f1; padding: 20px; text-align: center; font-size: 12px; color: #7f8c8d; }
            .button { display: inline-block; padding: 12px 30px; background: #3498db; color: #ffffff; text-decoration: none; border-radius: 4px; margin: 20px 0; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1><?php echo SITE_NAME; ?></h1>
            </div>
            <div class="content">
                <?php echo $content; ?>
            </div>
            <div class="footer">
                <p>&copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?>. All rights reserved.</p>
                <p><?php echo BUSINESS_ADDRESS; ?> | <?php echo CONTACT_PHONE; ?></p>
            </div>
        </div>
    </body>
    </html>
    <?php
    return ob_get_clean();
}

/**
 * Redirect helper
 */
function redirect($url, $permanent = false) {
    if ($permanent) {
        header("HTTP/1.1 301 Moved Permanently");
    }
    header("Location: " . $url);
    exit;
}

/**
 * Flash message helpers
 */
function set_flash_message($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type,
        'message' => $message
    ];
}

function get_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}

/**
 * Format date for display
 */
function format_date($date, $format = 'd M Y') {
    return date($format, strtotime($date));
}

/**
 * Calculate date difference in days
 */
function days_between($date1, $date2) {
    $datetime1 = new DateTime($date1);
    $datetime2 = new DateTime($date2);
    $interval = $datetime1->diff($datetime2);
    return $interval->days;
}

/**
 * Truncate text
 */
function truncate_text($text, $length = 100, $suffix = '...') {
    if (strlen($text) <= $length) {
        return $text;
    }
    return substr($text, 0, $length) . $suffix;
}

/**
 * Check rate limiting
 */
function check_rate_limit($identifier, $max_attempts, $time_window = 3600) {
    $key = 'rate_limit_' . md5($identifier);
    
    if (!isset($_SESSION[$key])) {
        $_SESSION[$key] = ['count' => 1, 'time' => time()];
        return true;
    }
    
    $data = $_SESSION[$key];
    
    // Reset if time window has passed
    if (time() - $data['time'] > $time_window) {
        $_SESSION[$key] = ['count' => 1, 'time' => time()];
        return true;
    }
    
    // Check if limit exceeded
    if ($data['count'] >= $max_attempts) {
        return false;
    }
    
    // Increment counter
    $_SESSION[$key]['count']++;
    return true;
}

/**
 * Log activity
 */
function log_activity($message, $level = 'INFO') {
    $log_file = ROOT_PATH . '/logs/activity.log';
    $log_dir = dirname($log_file);
    
    if (!file_exists($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $ip = get_client_ip();
    $log_message = "[{$timestamp}] [{$level}] [IP: {$ip}] {$message}" . PHP_EOL;
    
    file_put_contents($log_file, $log_message, FILE_APPEND);
}

/**
 * Get setting from database
 */
function get_setting($key, $default = '') {
    global $db;
    
    try {
        $db->prepare("SELECT setting_value FROM settings WHERE setting_key = :key LIMIT 1");
        $db->bind(':key', $key);
        $result = $db->fetch();
        
        return $result ? $result['setting_value'] : $default;
    } catch (Exception $e) {
        return $default;
    }
}

/**
 * Update setting in database
 */
function update_setting($key, $value) {
    global $db;
    
    try {
        if ($db->exists('settings', ['setting_key' => $key])) {
            return $db->update('settings', ['setting_value' => $value], ['setting_key' => $key]);
        } else {
            return $db->insert('settings', ['setting_key' => $key, 'setting_value' => $value]);
        }
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Generate pagination HTML
 */
function generate_pagination($current_page, $total_pages, $base_url) {
    if ($total_pages <= 1) {
        return '';
    }
    
    $html = '<div class="pagination">';
    
    // Previous button
    if ($current_page > 1) {
        $html .= '<a href="' . $base_url . '?page=' . ($current_page - 1) . '" class="page-link">&laquo; Previous</a>';
    }
    
    // Page numbers
    for ($i = 1; $i <= $total_pages; $i++) {
        if ($i == $current_page) {
            $html .= '<span class="page-link active">' . $i . '</span>';
        } else {
            $html .= '<a href="' . $base_url . '?page=' . $i . '" class="page-link">' . $i . '</a>';
        }
    }
    
    // Next button
    if ($current_page < $total_pages) {
        $html .= '<a href="' . $base_url . '?page=' . ($current_page + 1) . '" class="page-link">Next &raquo;</a>';
    }
    
    $html .= '</div>';
    
    return $html;
}
