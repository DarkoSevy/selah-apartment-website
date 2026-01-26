<?php
/**
 * API: Upload Proof of Payment
 */
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

header('Content-Type: application/json');

$auth = new Auth();
if (!$auth->isTenantLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
    exit;
}

$payment_id = isset($_POST['payment_id']) ? (int)$_POST['payment_id'] : 0;
$tenant = $auth->getCurrentTenant();

if (!$payment_id) {
    echo json_encode(['success' => false, 'message' => 'Payment ID is required.']);
    exit;
}

// Verify this payment belongs to the tenant
$db = Database::getInstance();
// In a real scenario, we'd fetch the payment and check tenant_id
// Since we are in MVP/Mock-Hybrid, we'll proceed if we have a valid tenant session

if (!isset($_FILES['proof_file']) || $_FILES['proof_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(['success' => false, 'message' => 'No file uploaded or upload error.']);
    exit;
}

$file = $_FILES['proof_file'];
$allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
$max_size = 5 * 1024 * 1024; // 5MB

if (!in_array($file['type'], $allowed_types)) {
    echo json_encode(['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, and PDF allowed.']);
    exit;
}

if ($file['size'] > $max_size) {
    echo json_encode(['success' => false, 'message' => 'File too large. Max size is 5MB.']);
    exit;
}

// Create directory if not exists
$upload_dir = __DIR__ . '/../uploads/proofs/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// Generate unique filename
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'proof_' . $payment_id . '_' . time() . '.' . $extension;
$target_path = $upload_dir . $filename;
$relative_path = '/uploads/proofs/' . $filename;

if (move_uploaded_file($file['tmp_name'], $target_path)) {
    // Update database
    try {
        if (defined('USING_MOCK_DB') && USING_MOCK_DB) {
            // Support for mock DB update
            $db->updatePayment($payment_id, ['proof_of_payment' => $relative_path]);
        } else {
            // Real DB update
            $db->prepare("UPDATE payments SET proof_of_payment = :proof WHERE id = :id AND tenant_id = :tenant_id");
            $db->bind(':proof', $relative_path);
            $db->bind(':id', $payment_id);
            $db->bind(':tenant_id', $tenant['id']);
            $db->execute();
        }
        
        echo json_encode([
            'success' => true, 
            'message' => 'Proof of payment uploaded successfully!',
            'file_path' => $relative_path
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database update failed: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save uploaded file.']);
}
