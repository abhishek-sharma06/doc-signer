<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card dash-card">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="fa-solid fa-address-card fs-3"></i>
                        </div>
                        <h3 class="fw-bold">Complete Your Profile</h3>
                        <p class="text-muted">We need a few more details before you can start signing documents.</p>
                    </div>

                    <form action="<?= $base_url ?>/user/profile" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= $this->generateCsrfToken() ?>">

                        <div class="mb-3">
                            <label class="form-label fw-medium">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="+1 234 567 8900" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-medium">Full Address</label>
                            <textarea name="address" class="form-control" rows="3" placeholder="123 Main St, City, Country" required><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-medium d-flex justify-content-between align-items-center">
                                Current Location
                                <button type="button" class="btn btn-sm btn-outline-primary" id="btn-get-location"><i class="fa-solid fa-location-crosshairs me-1"></i> Auto-detect</button>
                            </label>
                            <input type="text" name="location" id="location-input" class="form-control" value="<?= htmlspecialchars($user['location'] ?? '') ?>" placeholder="e.g. New York, USA" required>
                            <small class="text-muted">This location will be recorded with your signatures.</small>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Save Profile & Continue</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('btn-get-location').addEventListener('click', function() {
    if (navigator.geolocation) {
        this.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Detecting...';
        navigator.geolocation.getCurrentPosition(function(position) {
            // For a real app, use reverse geocoding API here. We'll just put coords for demo.
            const lat = position.coords.latitude.toFixed(4);
            const lon = position.coords.longitude.toFixed(4);
            document.getElementById('location-input').value = `Lat: ${lat}, Lon: ${lon}`;
            document.getElementById('btn-get-location').innerHTML = '<i class="fa-solid fa-check me-1"></i> Detected';
            document.getElementById('btn-get-location').classList.replace('btn-outline-primary', 'btn-success');
        }, function(error) {
            alert('Unable to retrieve your location. Please enter it manually.');
            document.getElementById('btn-get-location').innerHTML = '<i class="fa-solid fa-location-crosshairs me-1"></i> Auto-detect';
        });
    } else {
        alert('Geolocation is not supported by your browser.');
    }
});
</script>

<?php include __DIR__ . '/../layout/footer.php'; ?>
