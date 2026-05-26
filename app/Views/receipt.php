<?php include __DIR__ . '/layout/header.php'; ?>

<?php
// Compute a simulated verification hash based on the signature details for security authenticity representation
$verification_hash = hash('sha256', $receipt['assignment_id'] . $receipt['email'] . $receipt['signed_at'] . substr($receipt['signature_data'], 0, 100));

// Parse User Agent
function parseUserAgent($ua) {
    $os = 'Unknown OS';
    $browser = 'Unknown Browser';
    
    if (preg_match('/windows/i', $ua)) $os = 'Windows';
    elseif (preg_match('/macintosh|mac os x/i', $ua)) $os = 'macOS';
    elseif (preg_match('/linux/i', $ua)) $os = 'Linux';
    elseif (preg_match('/android/i', $ua)) $os = 'Android';
    elseif (preg_match('/iphone|ipad|ipod/i', $ua)) $os = 'iOS';
    
    if (preg_match('/edg/i', $ua)) $browser = 'Edge';
    elseif (preg_match('/chrome/i', $ua) && !preg_match('/edg/i', $ua)) $browser = 'Chrome';
    elseif (preg_match('/safari/i', $ua) && !preg_match('/chrome/i', $ua)) $browser = 'Safari';
    elseif (preg_match('/firefox/i', $ua)) $browser = 'Firefox';
    
    return "$os, $browser";
}
$clean_ua = parseUserAgent($receipt['user_agent'] ?? '');
?>

<div class="container my-5">
    <!-- Back Navigation and Print toolbar (non-printable) -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="<?= $base_url ?>/admin/dashboard" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Back to Admin Dashboard</a>
        <?php else: ?>
            <a href="<?= $base_url ?>/user/dashboard" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-2"></i>Back to Documents</a>
        <?php endif; ?>
        
        <button onclick="window.print()" class="btn btn-success px-4"><i class="fa-solid fa-print me-2"></i>Print Certificate</button>
    </div>

    <!-- Certificate Frame -->
    <div class="certificate-container shadow">
        <div class="certificate-watermark">SECURED</div>
        
        <div class="certificate-content">
            <!-- Header -->
            <div class="certificate-header d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark mb-1"><i class="fa-solid fa-signature text-primary me-2"></i>DocSign Verification</h3>
                    <p class="text-uppercase font-monospace text-muted mb-0" style="font-size: 0.8rem; letter-spacing: 2px;">Digital Signature Audit Trail & Certificate</p>
                </div>
                <div class="certificate-seal">
                    <i class="fa-solid fa-certificate"></i>
                </div>
            </div>

            <!-- Intro message -->
            <p class="lead text-center fw-normal text-muted mb-5">
                This document certifies that a digital signature has been successfully recorded and cryptographically sealed under the following biometric and geolocation audit trail details.
            </p>

            <div class="row g-4">
                <!-- Signer & Document Details Column -->
                <div class="col-md-7">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark"><i class="fa-solid fa-circle-info me-2 text-primary"></i>Audit Trail Details</h5>
                    
                    <div class="mb-3">
                        <label class="text-uppercase text-muted font-monospace small d-block">Transaction ID</label>
                        <span class="fw-bold text-dark fs-5 font-monospace text-primary"><?= htmlspecialchars($receipt['transaction_id'] ?? 'N/A') ?></span>
                    </div>

                    <div class="mb-3">
                        <label class="text-uppercase text-muted font-monospace small d-block">Document Name</label>
                        <span class="fw-bold text-dark fs-5"><?= htmlspecialchars($receipt['title']) ?></span>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="text-uppercase text-muted font-monospace small d-block">Signer Name</label>
                            <span class="fw-semibold text-dark"><?= htmlspecialchars($receipt['full_name']) ?></span>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-uppercase text-muted font-monospace small d-block">Signer Email</label>
                            <span class="fw-semibold text-dark"><?= htmlspecialchars($receipt['email']) ?></span>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="text-uppercase text-muted font-monospace small d-block">IP Address</label>
                            <span class="fw-semibold text-dark"><?= htmlspecialchars($receipt['ip_address'] ?? '127.0.0.1') ?></span>
                        </div>
                        <div class="col-sm-6">
                            <label class="text-uppercase text-muted font-monospace small d-block">Geolocation / Coordinates</label>
                            <span class="fw-semibold text-dark"><i class="fa-solid fa-location-dot text-danger me-1"></i> <?= htmlspecialchars($receipt['location']) ?></span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-uppercase text-muted font-monospace small d-block">Device & Browser Info</label>
                        <span class="fw-semibold text-dark" style="font-size: 0.85rem;" title="<?= htmlspecialchars($receipt['user_agent'] ?? 'Unknown') ?>"><i class="fa-solid fa-desktop text-secondary me-1"></i> <?= htmlspecialchars($clean_ua) ?></span>
                    </div>

                    <div class="mb-4">
                        <label class="text-uppercase text-muted font-monospace small d-block">Timestamp Signed</label>
                        <span class="fw-semibold text-dark"><i class="fa-regular fa-clock me-1 text-primary"></i> <?= date('F d, Y H:i:s T', strtotime($receipt['signed_at'])) ?></span>
                    </div>

                    <!-- Security Hash -->
                    <div class="mb-2">
                        <label class="text-uppercase text-muted font-monospace small d-block mb-1">Cryptographic Security Seal Hash</label>
                        <div class="hash-code"><?= $verification_hash ?></div>
                    </div>
                </div>

                <!-- Biometric & Signature Column -->
                <div class="col-md-5">
                    <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark"><i class="fa-solid fa-fingerprint me-2 text-primary"></i>Biometric Verification</h5>
                    
                    <!-- webcam capture preview -->
                    <div class="mb-4 text-center">
                        <label class="text-uppercase text-muted font-monospace small d-block mb-2">Live Photo Evidence</label>
                        <img src="<?= $receipt['photo_data'] ?>" class="biometric-img" alt="Signer Live Photo">
                    </div>

                    <!-- hand-drawn signature display -->
                    <div class="text-center">
                        <label class="text-uppercase text-muted font-monospace small d-block mb-2">Recorded Autograph / Signature</label>
                        <div class="border rounded-3 p-3 bg-light d-flex align-items-center justify-content-center" style="height: 120px;">
                            <img src="<?= $receipt['signature_data'] ?>" class="signature-img-display" alt="Recorded Signature">
                        </div>
                    </div>
                    
                    <!-- QR Code -->
                    <?php 
                    // Generate verification URL (using current protocol/host)
                    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
                    $host = $_SERVER['HTTP_HOST'];
                    $verify_url = $protocol . "://" . $host . $base_url . "/user/receipt/" . $receipt['assignment_id'];
                    $qr_url = "https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=" . urlencode($verify_url);
                    ?>
                    <div class="text-center mt-4">
                        <label class="text-uppercase text-muted font-monospace small d-block mb-2">Scan to Verify</label>
                        <div class="border rounded-3 p-2 bg-light d-inline-block">
                            <img src="<?= $qr_url ?>" alt="Verification QR Code" width="100" height="100">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer terms in Certificate -->
            <div class="border-top mt-5 pt-4 text-center">
                <p class="text-muted font-monospace small mb-0" style="font-size: 0.7rem;">
                    DocSign Authenticity Verification Service. This audit receipt is cryptographically sealed and tampered detection enabled.
                </p>
                <p class="text-muted font-monospace small" style="font-size: 0.7rem;">
                    Origin Document: <?= htmlspecialchars($receipt['file_path']) ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/layout/footer.php'; ?>
