<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/db-mock.php';

$auth = new Auth();
$auth->requireTenantLogin();
$db = Database::getInstance();
$tenant = $auth->getCurrentTenant();

// Get document ID
$docId = $_GET['id'] ?? 0;
$documents = $db->getDocumentsByTenant($tenant['id']);
$document = null;

// Find document
foreach ($documents as $doc) {
    if ($doc['id'] == $docId) {
        $document = $doc;
        break;
    }
}

// Check if document exists and belongs to tenant
if (!$document) {
    header('HTTP/1.0 404 Not Found');
    die('Document not found or access denied');
}

// In production, this would serve the actual file
// For demo, we'll generate a simple PDF-like response
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $document['file_name'] . '"');
header('Content-Length: ' . $document['file_size']);

// Generate demo PDF content
echo "%PDF-1.4\n";
echo "1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n";
echo "2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj\n";
echo "3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 612 792]>>endobj\n";
echo "trailer<</Root 1 0 R/Size 4>>\n";
echo "%%EOF\n";

// Note: In production, you would:
// 1. Store actual PDFs in a secure directory
// 2. Read the file: readfile($filePath);
// 3. Use proper security checks
// 4. Log download activity
exit;
