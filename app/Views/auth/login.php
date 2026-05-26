<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="auth-wrapper">
    <div class="glass-card">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-circle mb-3" style="width: 60px; height: 60px;">
                <i class="fa-solid fa-lock fs-3"></i>
            </div>
            <h3 class="fw-bold">Welcome Back</h3>
            <p class="text-muted">Sign in to continue to DocSign</p>
        </div>

        <form action="<?= $base_url ?>/login" method="POST">
            <input type="hidden" name="csrf_token" value="<?= $this->generateCsrfToken() ?>">
            
            <div class="mb-3">
                <label class="form-label fw-medium">Email address</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-regular fa-envelope"></i></span>
                    <input type="email" name="email" class="form-control border-start-0" placeholder="Enter your email" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label fw-medium d-flex justify-content-between">
                    Password
                    <a href="#" class="text-decoration-none small text-primary">Forgot Password?</a>
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-key"></i></span>
                    <input type="password" name="password" id="loginPassword" class="form-control border-start-0 border-end-0" placeholder="Enter your password" required>
                    <button class="btn border border-start-0 bg-white text-muted" type="button" onclick="togglePassword('loginPassword', this)">
                        <i class="fa-regular fa-eye"></i>
                    </button>
                </div>
            </div>
            
            <div class="d-grid mb-3">
                <button type="submit" class="btn btn-primary btn-lg">Sign In</button>
            </div>
            
            <div class="text-center mt-3">
                <p class="text-muted small">Don't have an account? <a href="<?= $base_url ?>/register" class="fw-bold text-primary text-decoration-none">Register here</a></p>
                <div class="mt-3 border-top pt-3">
                    <a href="<?= $base_url ?>/admin/login" class="text-muted small text-decoration-none"><i class="fa-solid fa-shield-halved me-1"></i>Admin Login</a>
                </div>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
