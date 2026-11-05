<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <h2 class="fw-bold mb-4">Settings</h2>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">Profile Information</h5>
                    <p class="text-muted small mb-4">Update your account's profile information and email address.</p>
                    
                    <form id="profile-form" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST" novalidate>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Username</label>
                                <input type="text" name="username" class="form-control py-2" value="<?= htmlspecialchars($user['username']) ?>" required title="Username">
                                <div class="form-text text-muted" style="font-size: 0.75rem; line-height: 1.3;">
                                    Username must be 3-20 characters long (letters, numbers, and underscores).
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address</label>
                                <input type="email" name="email" class="form-control py-2" value="<?= htmlspecialchars($user['email']) ?>" required title="Email Address">
                            </div>
                            <div class="col-12 text-end mt-4">
                                <button type="submit" class="btn btn-primary px-4 fw-bold">Save Profile</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3">Update Password</h5>
                    <p class="text-muted small mb-4">Ensure your account is using a long, random password to stay secure.</p>
                    
                    <form id="password-form" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="POST" novalidate>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Current Password</label>
                            <input type="password" name="current_password" class="form-control py-2" required>
                        </div>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">New Password</label>
                                <input type="password" name="new_password" class="form-control py-2" required title="New Password">
                                <div class="form-text text-muted" style="font-size: 0.75rem; line-height: 1.3;">
                                    Must be 8+ characters with an uppercase letter, lowercase letter, number, and special character.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Confirm New Password</label>
                                <input type="password" name="confirm_password" class="form-control py-2" required title="Confirm New Password">
                            </div>
                        </div>

                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-dark px-4 fw-bold">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>

            </div>
            <script src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/resources/js/user-settings-validation.js" defer></script>
            <div class="mt-5 pt-4 border-top">
                <h5 class="text-danger fw-bold">Danger Zone</h5>
                <p class="text-muted small">Once you delete your account, there is no going back. Please be certain.</p>
                <a href="<?= BASE_URL ?>user/deleteAccount" class="btn btn-outline-danger btn-sm" id="delete-account">Delete Account</a>
            </div>

        </div>
    </div>
</div>