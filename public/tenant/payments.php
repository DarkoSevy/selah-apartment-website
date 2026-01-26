<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/auth.php';

$auth = new Auth();
$auth->requireTenantLogin();
$db = Database::getInstance();
$tenant = $auth->getCurrentTenant();
$payments = $db->getPaymentsByTenant($tenant['id']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment History</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f5f7fa; }
        .header { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 15px 0; margin-bottom: 30px; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        .header .container { display: flex; justify-content: space-between; align-items: center; }
        .nav { display: flex; gap: 20px; }
        .nav a { color: #333; text-decoration: none; }
        .card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background: #f8f9fa; padding: 12px; text-align: left; font-weight: 600; }
        td { padding: 12px; border-bottom: 1px solid #f0f0f0; }
        .back { display: inline-block; margin-bottom: 20px; color: #667eea; text-decoration: none; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h2><?php echo SITE_NAME; ?></h2>
            <nav class="nav">
                <a href="/tenant/dashboard.php">Dashboard</a>
                <a href="/tenant/payments.php"><strong>Payments</strong></a>
                <a href="/tenant/communications.php">Messages</a>
                <a href="/tenant/maintenance.php">Maintenance</a>
                <a href="/tenant/documents.php">Documents</a>
                <a href="/tenant/profile.php">Profile</a>
                <a href="/tenant/logout.php">Logout</a>
            </nav>
        </div>
    </div>
    <div class="container">
        <a href="/tenant/dashboard.php" class="back">← Back to Dashboard</a>
        <div class="card">
            <h2>Payment History</h2>
            <table>
                <thead>
                    <tr><th>Date</th><th>Amount</th><th>Method</th><th>Reference</th><th>Proof</th><th>Status</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $p): ?>
                        <tr>
                            <td><?php echo date('M d, Y', strtotime($p['payment_date'])); ?></td>
                            <td><strong><?php echo number_format($p['amount']); ?> RWF</strong></td>
                            <td><?php echo $p['payment_method']; ?></td>
                            <td><?php echo $p['reference_number']; ?></td>
                            <td>
                                <?php if (!empty($p['proof_of_payment'])): ?>
                                    <a href="<?php echo $p['proof_of_payment']; ?>" target="_blank" class="btn-small"><i class="fas fa-file-invoice"></i> View</a>
                                <?php else: ?>
                                    <button onclick="openUploadModal(<?php echo $p['id']; ?>)" class="btn-small btn-primary-lite">
                                        <i class="fas fa-upload"></i> Upload
                                    </button>
                                <?php endif; ?>
                            </td>
                            <td><span style="background:#d4edda;color:#155724;padding:4px 12px;border-radius:12px;font-size:12px;"><?php echo ucfirst($p['status']); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Upload Modal -->
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h3 style="margin-bottom: 20px;">Upload Payment Proof</h3>
            <form id="uploadForm" enctype="multipart/form-data">
                <input type="hidden" name="payment_id" id="modal_payment_id">
                <div style="margin-bottom: 20px;">
                    <p style="font-size: 14px; color: #666; margin-bottom: 10px;">Supported formats: JPG, PNG, PDF (Max 5MB)</p>
                    <input type="file" name="proof_file" id="proof_file" required accept=".jpg,.jpeg,.png,.pdf" style="width: 100%; padding: 10px; border: 1px dashed #ccc; border-radius: 8px;">
                </div>
                <button type="submit" class="btn-block" id="uploadBtn">Upload Proof</button>
                <p id="uploadStatus" style="margin-top: 15px; font-size: 14px; text-align: center; display: none;"></p>
            </form>
        </div>
    </div>

    <style>
        .btn-small { padding: 4px 10px; font-size: 11px; border-radius: 4px; text-decoration: none; cursor: pointer; border: none; }
        .btn-primary-lite { background: #667eea; color: white; }
        .btn-block { width: 100%; padding: 12px; background: #667eea; color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .modal { display: none; position: fixed; z-index: 1001; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); }
        .modal-content { background: white; margin: 15% auto; padding: 30px; border-radius: 12px; width: 400px; position: relative; }
        .close { position: absolute; right: 20px; top: 15px; font-size: 24px; cursor: pointer; color: #999; }
    </style>

    <script>
        function openUploadModal(paymentId) {
            document.getElementById('modal_payment_id').value = paymentId;
            document.getElementById('uploadModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('uploadModal').style.display = 'none';
            document.getElementById('uploadStatus').style.display = 'none';
            document.getElementById('uploadForm').reset();
        }

        document.getElementById('uploadForm').onsubmit = async function(e) {
            e.preventDefault();
            const btn = document.getElementById('uploadBtn');
            const status = document.getElementById('uploadStatus');
            
            btn.disabled = true;
            btn.textContent = 'Uploading...';
            status.style.display = 'block';
            status.textContent = 'Processing...';
            status.style.color = '#666';

            const formData = new FormData(this);
            try {
                const response = await fetch('/api/upload-payment-proof.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                
                if (result.success) {
                    status.textContent = result.message;
                    status.style.color = 'green';
                    setTimeout(() => location.reload(), 1500);
                } else {
                    status.textContent = result.message;
                    status.style.color = 'red';
                    btn.disabled = false;
                    btn.textContent = 'Upload Proof';
                }
            } catch (error) {
                status.textContent = 'Upload failed: Connection error';
                status.style.color = 'red';
                btn.disabled = false;
                btn.textContent = 'Upload Proof';
            }
        };

        window.onclick = function(event) {
            if (event.target == document.getElementById('uploadModal')) closeModal();
        }
    </script>
</body>
</html>
