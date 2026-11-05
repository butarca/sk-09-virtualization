<div class="container my-5">
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm text-center p-4" style="border-radius: 12px;">
                <div class="card-body">
                    <div class="mx-auto mb-3 bg-secondary text-white d-flex align-items-center justify-content-center rounded-circle shadow-sm" 
                        style="width: 90px; height: 90px; font-size: 2.5rem; font-weight: 600;">
                        <?= strtoupper(substr($qUsername, 0, 1)) ?>
                    </div>
                    <h4 class="fw-bold mb-1"><?= htmlspecialchars($qUsername) ?></h4>
                    <p class="text-muted small mb-0">ThreadIt Member since <?= date('F Y', strtotime($qUser['created_at'])) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 12px;">
                <div class="card-body">
                    <h3 class="fw-bold mb-4">About <?= htmlspecialchars($qUsername) ?></h3>
                    
                    <div class="row mb-3 pb-3 border-bottom align-items-center">
                        <div class="col-sm-3">
                            <h6 class="mb-0 text-secondary fw-semibold">Username</h6>
                        </div>
                        <div class="col-sm-9 text-dark font-monospace">
                            @<?= htmlspecialchars($qUsername) ?>
                        </div>
                    </div>
                    <div class="row mb-3 pb-3 border-bottom align-items-center">
                        <div class="col-sm-3">
                            <h6 class="mb-0 text-secondary fw-semibold">Joined</h6>
                        </div>
                        <div class="col-sm-9 text-dark">
                            <?= date('F j, Y', strtotime($qUser['created_at'])) ?>
                        </div>
                    </div>
                    <div class="row mb-3 pb-3 border-bottom align-items-center">
                        <div class="col-sm-3">
                            <h6 class="mb-0 text-secondary fw-semibold">Threads</h6>
                        </div>
                        <div class="col-sm-9 text-dark">
                            <?= $threadCount ?? 0 ?>
                        </div>
                    </div>
                    <?php $user_id = isset($qUser) ? (int)$qUser["id"] : ((isset($user) && isset($user["id"])) ? (int)$user["id"] : 0); if (isset($_SESSION["user"]) && (int)$_SESSION["user"]["id"] === (int)$user_id): ?>
                        <a href="<?= BASE_URL ?>user/settings" class="btn btn-sm btn-primary">User settings</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="card col-12 mt-4 border-0 shadow-sm p-4" style="border-radius: 12px;">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3 border-bottom pb-2">
                <h5 class="fw-bold mb-0">Recent Threads</h5>
            </div>
            <?php if (empty($threads ?? [])): ?>
                <p class="text-muted small mb-0">This user hasn't posted any threads yet.</p>
            <?php else: ?>
                <div class="list-group">
                    <?php foreach ($threads as $thread): ?>
                        <div class="list-group-item p-0 border-0">
                            <div class="p-3">
                                <?php include("view/partial/threadCard.php"); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>      
        </div>
    </div>
</div>