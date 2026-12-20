<?php /* Portal pages header. Set $pageTitle and $roleTag before including. */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> | Tripora</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header class="portal-top"><div style="display:flex;gap:14px;align-items:center"><a class="logo" href="../index.php">TRIPORA</a><span class="role-tag"><?= e($roleTag) ?></span></div>
<div class="right"><span>Hello, <strong><?= e(current_user()['name']) ?></strong></span><a class="btn light" href="../controllers/LogoutController.php">Logout</a></div></header>
<?php show_flash(); ?>
