<div class="container d-flex justify-content-center align-items-center min-vh-100 py-5">
    <div class="card p-4 shadow-sm border-0" style="width:100%; max-width:800px; border-radius:12px;">
        <div class="card-body">
            <div class="mb-4 text-center">
                <h2 class="fw-bold">Create Thread</h2>
                <p class="text-muted small">Share something with the community.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form id="thread-form" action="<?= BASE_URL ?>thread/add" method="post" novalidate>
                <div class="mb-3">
                    <label for="title" class="form-label fw-semibold text-secondary">Title</label>
                    <input type="text" class="form-control py-2" id="title" name="title" required placeholder="Thread title" value="<?= isset($title) ? htmlspecialchars($title) : '' ?>">
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label fw-semibold text-secondary">Content</label>
                    <textarea class="form-control" id="content" name="content" rows="8" required placeholder="Write your thread..."><?= isset($content) ? htmlspecialchars($content) : '' ?></textarea>
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <a href="<?= BASE_URL ?>main" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary fw-bold">Create Thread</button>
                </div>
            </form>
        </div>
    </div>
</div>
