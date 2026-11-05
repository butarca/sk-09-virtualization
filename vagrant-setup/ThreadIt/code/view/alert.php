<div class="container">
    <div class="alert alert-<?= isset($type) ? $type : 'danger' ?> mt-4" role="alert">
        <h4 class="alert-heading"><?= isset($heading) ? $heading : 'Error!' ?></h4>
        <p><?= isset($message) ? $message : 'Something went wrong. Please try again later.' ?></p>
        <hr>
        <a href="<?= BASE_URL ?>" class="btn btn-primary">Go back to home</a>
    </div>
</div>