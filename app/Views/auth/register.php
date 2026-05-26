<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="auth-wrapper">
    <div class="glass-card" style="max-width: 500px;">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3" style="width: 60px; height: 60px;">
                <i class="fa-solid fa-user-plus fs-3"></i>
            </div>
            <h3 class="fw-bold">Create Account</h3>
            <p class="text-muted">Join DocSign to start signing securely</p>
        </div>

        <form action="<?= $base_url ?>/register" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $this->generateCsrfToken() ?>">
            
            <div class="mb-3">
                <label class="form-label fw-medium">Full Name</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-regular fa-user"></i></span>
                    <input type="text" name="full_name" class="form-control border-start-0" placeholder="Enter your full name" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium">Email address</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="Enter your email" required>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-medium">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password" id="regPassword" class="form-control border-start-0 border-end-0" placeholder="Create password" required>
                        <button class="btn border border-start-0 bg-white text-muted" type="button" onclick="togglePassword('regPassword', this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label fw-medium">Confirm</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" name="password_confirm" id="regConfirm" class="form-control border-start-0 border-end-0" placeholder="Confirm password" required>
                        <button class="btn border border-start-0 bg-white text-muted" type="button" onclick="togglePassword('regConfirm', this)">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary btn-lg">Register</button>
            </div>
            
            <div class="text-center mt-3">
                <p class="text-muted small">Already have an account? <a href="<?= $base_url ?>/login" class="fw-bold text-primary text-decoration-none">Sign in</a></p>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
