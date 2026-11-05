<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card p-4 shadow-sm border-0" style="width: 100%; max-width: 450px; border-radius: 12px;">
        <div class="card-body">
            <div class="text-center mb-4">
                <h2 class="fw-bold">Sign Up</h2>
                <p class="text-muted small">Create an account to get started.</p>
            </div>
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <form id="register-form" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" novalidate>
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold text-secondary">Username</label>
                    <input type="text" class="form-control py-2" id="username" name="username" required placeholder="Enter username" title="Username" value="<?= isset($username) ? htmlspecialchars($username) : '' ?>">
                    <div class="form-text text-muted" style="font-size: 0.75rem; line-height: 1.3;">
                        Username must be 3-20 characters long (letters, numbers, and underscores).
                    </div>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold text-secondary">Email</label>
                    <input type="email" class="form-control py-2" id="email" name="email" required placeholder="Enter email" title="Email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>">
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold text-secondary">Password</label>
                    <input type="password" class="form-control py-2" id="password" name="password" required placeholder="Enter password" title="Password">
                    <div class="form-text text-muted" style="font-size: 0.75rem; line-height: 1.3;">
                        Must be 8+ characters with an uppercase letter, lowercase letter, number, and special character.
                    </div>
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Create Account</button>
                </div>
            </form>
            <script src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/resources/js/register-validation.js" defer></script>
            <div class="text-center mt-4 pt-2 border-top">
                <p class="mb-0 small text-muted">Already have an account? <a href="<?= BASE_URL ?>user/login" class="text-decoration-none fw-semibold">Log In</a></p>
            </div>
        </div>
    </div>
</div>