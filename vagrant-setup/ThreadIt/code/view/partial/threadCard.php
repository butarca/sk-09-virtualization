<div class="card shadow-sm mb-1" data-thread-card="<?= (int)$thread['id'] ?>">
    <div class="card-body">
        <h5 class="card-title">
            <a href="<?= BASE_URL ?>thread/show?id=<?= (int)$thread['id'] ?>" class="text-decoration-none"><?= htmlspecialchars($thread['title']) ?></a>
        </h5>
        <p class="card-subtitle mb-2 text-muted small">by <a href="<?= BASE_URL ?>user/profile?qUser=<?= urlencode($thread['author_username']) ?>">@<?= htmlspecialchars($thread['author_username']) ?></a>
            • <?= htmlspecialchars($thread['created_at']) ?></p>
        <p class="card-text"><?= nl2br(htmlspecialchars(strlen($thread['content']) > 300 ? substr($thread['content'], 0, 300) . '…' : $thread['content'])) ?></p>
        <div class="d-flex justify-content-between align-items-center gap-2 mt-3">
            <div class="d-flex align-items-center gap-2">
                <span class="badge" data-thread-vote-plus-badge>+ <?= (int)($thread['vote_plus'] ?? 0) ?></span>
                <span class="badge" data-thread-vote-minus-badge>- <?= (int)($thread['vote_minus'] ?? 0) ?></span>
                <?php if (isset($_SESSION["user"])): ?>
                    <form action="<?= BASE_URL ?>thread/ajax/vote" method="post" class="d-inline-flex gap-1 js-thread-vote">
                        <input type="hidden" name="thread_id" value="<?= (int)$thread['id'] ?>">
                        <input type="hidden" name="vote" value="1">
                        <button type="submit" class="btn btn-sm btn-outline-success mx-1" data-thread-vote-button="1"><i class="bi bi-hand-thumbs-up"></i></button>
                    </form>
                    <form action="<?= BASE_URL ?>thread/ajax/vote" method="post" class="d-inline-flex gap-1 js-thread-vote">
                        <input type="hidden" name="thread_id" value="<?= (int)$thread['id'] ?>">
                        <input type="hidden" name="vote" value="-1">
                        <button type="submit" class="btn btn-sm btn-outline-danger mx-1" data-thread-vote-button="-1"><i class="bi bi-hand-thumbs-down"></i></button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= BASE_URL ?>thread/show?id=<?= (int)$thread['id'] ?>" class="btn btn-sm btn-outline-primary mr-2">
                    <i class="bi bi-book"></i>
                    View</a>
                <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["id"] === $thread['user_id']): ?>
                    <form class="confirm-delete" action="<?= BASE_URL ?>thread/delete" method="post" data-confirm="Delete this thread? This action cannot be undone.">
                        <input type="hidden" name="thread_id" value="<?= (int)$thread['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash3"></i>
                            Delete</button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
