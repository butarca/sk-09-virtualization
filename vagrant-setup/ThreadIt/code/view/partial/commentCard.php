<div class="list-group-item" data-comment-card="<?= (int)$comment['id'] ?>">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="fw-semibold">@<?= htmlspecialchars($comment['author_username']) ?></span>
        <small class="text-muted"><?= htmlspecialchars($comment['created_at']) ?></small>
    </div>
    <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="badge d-inline-flex" >
            <p class="mr-2" data-comment-vote-plus-badge>+ <?= (int)($comment['vote_plus'] ?? 0) ?> </p>
            <p data-comment-vote-minus-badge> - <?= (int)($comment['vote_minus'] ?? 0) ?></p>
        </span>
        <?php if (isset($_SESSION["user"])): ?>
            <div class="d-flex gap-1">
                <form action="<?= BASE_URL ?>thread/ajax/comment/vote" method="post" class="d-inline-flex gap-1 js-comment-vote">
                    <input type="hidden" name="thread_id" value="<?= (int)$comment['thread_id'] ?>">
                    <input type="hidden" name="comment_id" value="<?= (int)$comment['id'] ?>">
                    <input type="hidden" name="vote" value="1">
                    <button type="submit" class="btn btn-sm mx-1 btn-outline-success<?= isset($comment['user_vote']) && $comment['user_vote'] === 1 ? ' active' : '' ?> js-comment-vote-btn" data-comment-vote-button="1">
                        <i class="bi bi-hand-thumbs-up"></i>
                    </button>
                </form>
                <form action="<?= BASE_URL ?>thread/ajax/comment/vote" method="post" class="d-inline-flex gap-1 js-comment-vote">
                    <input type="hidden" name="thread_id" value="<?= (int)$comment['thread_id'] ?>">
                    <input type="hidden" name="comment_id" value="<?= (int)$comment['id'] ?>">
                    <input type="hidden" name="vote" value="-1">
                    <button type="submit" class="btn btn-sm mx-1 btn-outline-danger<?= isset($comment['user_vote']) && $comment['user_vote'] === -1 ? ' active' : '' ?> js-comment-vote-btn" data-comment-vote-button="-1">
                        <i class="bi bi-hand-thumbs-down"></i>
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
    <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($comment['content']) ?></p>
    <?php if (isset($_SESSION["user"]) && $_SESSION["user"]["id"] === $comment['user_id']): ?>
        <form class="mt-3 confirm-delete" action="<?= BASE_URL ?>thread/comment/delete" method="post" data-confirm="Delete this comment? This cannot be undone.">
            <input type="hidden" name="comment_id" value="<?= (int)$comment['id'] ?>">
            <input type="hidden" name="thread_id" value="<?= (int)$comment['thread_id'] ?>">
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash3"></i>
                Delete comment
            </button>
        </form>
    <?php endif; ?>
</div>