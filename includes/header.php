<?php /* Public pages header. Set $pageTitle before including. */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($pageTitle) ?> | Tripora</title>
<link rel="stylesheet" href="../css/style.css">
</head>
<body>
<header>
<nav class="navbar"><a class="logo" href="../index.php">TRIPORA</a>
<ul class="nav-links"><li><a href="../index.php">Home</a></li><li><a href="../index.php#about">About</a></li><li><a href="../index.php#how">How it works</a></li><li><a href="../index.php#portals">Portals</a></li></ul>
<div class="nav-actions"><a class="btn" href="../views/login.php">Login</a></div></nav>
</header>
<?php show_flash(); ?>
