<div class="container py-4" data-thread-card="<?= (int)$thread['id'] ?>">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="mb-1"><?= htmlspecialchars($thread['title']) ?></h3>
            <div class="mb-2">
                <span class="badge" data-thread-vote-plus-badge>+ <?= (int)($thread['vote_plus'] ?? 0) ?></span>
                <span class="badge" data-thread-vote-minus-badge>- <?= (int)($thread['vote_minus'] ?? 0) ?></span>
                <?php if (isset($_SESSION["user"])): ?>
                <form action="<?= BASE_URL ?>thread/ajax/vote" method="post" class="d-inline-flex gap-1 ms-2 js-thread-vote" data-thread-vote-form>
                        <input type="hidden" name="thread_id" value="<?= (int)$thread['id'] ?>">
                        <input type="hidden" name="vote" value="1">
                        <button type="submit" class="btn btn-sm btn-outline-success<?= isset($thread_vote) && $thread_vote === 1 ? ' active' : '' ?> js-thread-vote-btn" data-thread-vote-button="1"><i class="bi bi-hand-thumbs-up"></i></button>
                </form>
                <form action="<?= BASE_URL ?>thread/ajax/vote" method="post" class="d-inline-flex gap-1 js-thread-vote" data-thread-vote-form>
                    <input type="hidden" name="thread_id" value="<?= (int)$thread['id'] ?>">
                    <input type="hidden" name="vote" value="-1">
                    <button type="submit" class="btn btn-sm btn-outline-danger<?= isset($thread_vote) && $thread_vote === -1 ? ' active' : '' ?> js-thread-vote-btn" data-thread-vote-button="-1"><i class="bi bi-hand-thumbs-down"></i></button>
                </form>
                <?php endif; ?>
            </div>
            <p class="text-muted small mb-0">by <a href="<?= BASE_URL ?>user/profile?qUser=<?= urlencode($thread['author_username']) ?>">@<?= htmlspecialchars($thread['author_username']) ?></a>
                • <?= htmlspecialchars($thread['created_at']) ?></p>
        </div>
        <a href="<?= BASE_URL ?>main" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-return-left"></i>
            Back to threads</a>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <p class="card-text" style="white-space: pre-wrap;"><?= htmlspecialchars($thread['content']) ?></p>
            <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["id"] === $thread['user_id']): ?>
                <form class="mt-3 confirm-delete" action="<?= BASE_URL ?>thread/delete" method="post" data-confirm="Are you sure you want to delete this thread? This action cannot be undone.">
                    <input type="hidden" name="thread_id" value="<?= (int)$thread['id'] ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-trash3"></i>
                        Delete thread</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Add a comment</h5>
            <?php if (!isset($_SESSION["user"])): ?>
                <div class="alert alert-warning">Please <a href="<?= BASE_URL ?>user/login">log in</a> to comment.</div>
            <?php else: ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger" role="alert"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <form action="<?= BASE_URL ?>thread/ajax/comment/create" method="post" data-comment-form novalidate>
                    <input type="hidden" name="thread_id" value="<?= (int)$thread['id'] ?>">
                    <div class="mb-3">
                        <textarea class="form-control" name="content" rows="4" required placeholder="Write your comment..."><?= isset($commentContent) ? htmlspecialchars($commentContent) : '' ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Post comment</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="mb-3">
        <h5 class="fw-bold">Comments</h5>
        <?php if (empty($comments)): ?>
            <div class="alert alert-info">No comments yet.</div>
        <?php else: ?>
            <div class="list-group" data-comments-list>
                <?php foreach ($comments as $comment): ?>
                    <?php include("view/partial/commentCard.php"); ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>