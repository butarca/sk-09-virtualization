<div class="container d-flex justify-content-center align-items-center min-vh-100">
    <div class="card p-4 shadow-sm border-0" style="width: 100%; max-width: 420px; border-radius: 12px;">
        <div class="card-body">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Log In</h2>
                <p class="text-muted small">Welcome back! Please enter your details.</p>
            </div>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form id="login-form" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold text-secondary">Username or Email</label>
                    <input type="text" class="form-control py-2" id="username" name="username" required placeholder="Enter username or email" value="<?= isset($username) ? htmlspecialchars($username) : '' ?>">
                </div>
                <div class="mb-4"> <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                    <input type="password" class="form-control py-2" id="password" name="password" required placeholder="Enter password">
                </div>
                <div class="mb-4">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Submit</button>
                </div>
            </form>
            <script src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/resources/js/login-validation.js" defer></script>
            <div class="text-center mt-4 pt-2 border-top">
                <p class="mb-1 small text-muted">Don't have an account? <a href="<?= BASE_URL ?>user/register" class="text-decoration-none fw-semibold">Sign Up</a></p>
                <p class="mb-0 small"><a href="#" class="text-decoration-none text-muted">Forgot password?</a></p>
            </div>
        </div>
    </div>
</div>