<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="mt-4 mb-2">Main site</h1>
            <p class="text-muted small mb-0">Latest threads from the community.</p>
        </div>
        <a href="<?= BASE_URL ?>thread/add" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle"></i>
            Create Thread</a>
    </div>

    <?php if (empty($threads)): ?>
        <div class="alert alert-info">No threads have been posted yet.</div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($threads as $thread): ?>
                <div class="col-12">
                    <?php include("view/partial/threadCard.php"); ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>