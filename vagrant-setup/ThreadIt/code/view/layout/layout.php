<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= isset($title) ? htmlspecialchars($title) : 'ThreadIt' ?></title>

    <link rel="stylesheet" type="text/css" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light h-100 overflow-hidden">
    <?php require_once("view/partial/navbar.php"); ?>
    <div class="overflow-auto p-4" style="max-height: calc(100vh - 70px);">
        <?= $content ?>
    </div>

    <script>
      window.BASE_URL = '<?= BASE_URL ?>';
    </script>

    <script src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/resources/js/ajax/ajax-comment.js" defer></script>
    <script src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/resources/js/ajax/ajax-comment-vote.js" defer></script>
    <script src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/resources/js/ajax/ajax-thread-vote.js" defer></script>
    <script src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/resources/js/ajax/ajax-search.js" defer></script>
    <script src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/resources/js/delete-confirmation.js" defer></script>
    <script src="<?= rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') ?>/resources/js/account-delete-conformation.js" defer></script>

</body>
</html>
