<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="auth-wrapper">
    <div class="glass-card">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-dark text-white rounded-circle mb-3" style="width: 60px; height: 60px;">
                <i class="fa-solid fa-shield-halved fs-3"></i>
            </div>
            <h3 class="fw-bold">Admin Portal</h3>
            <p class="text-muted">Secure access for administrators</p>
        </div>

        <form action="<?= $base_url ?>/admin/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $this->generateCsrfToken() ?>">
            
            <div class="mb-3">
                <label class="form-label fw-medium">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-user-shield"></i></span>
                    <input type="text" name="username" class="form-control border-start-0" placeholder="Enter admin username" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-medium">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-key"></i></span>
                    <input type="password" name="password" id="adminPassword" class="form-control border-start-0 border-end-0" placeholder="Enter admin password" required>
                    <button class="btn border border-start-0 bg-white text-muted" type="button" onclick="togglePassword('adminPassword', this)">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-dark btn-lg">Admin Login</button>
            </div>
            
            <div class="text-center mt-3 border-top pt-3">
                <a href="<?= $base_url ?>/login" class="text-muted small text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i>Back to User Login</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
