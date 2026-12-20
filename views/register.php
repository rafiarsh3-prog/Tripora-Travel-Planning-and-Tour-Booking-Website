<?php
require_once __DIR__ . '/../includes/functions.php';
$pageTitle = 'Register';
include __DIR__ . '/../includes/header.php';
?>
<section class="page-banner"><h1>Create a Traveler Account</h1><p>Other roles are created by the Administrator.</p></section>
<section class="content">
<form class="form-box" method="post" action="../controllers/RegisterController.php" novalidate>
<h2>Register</h2>
<?= csrf_field() ?>
<div class="form-group"><label for="name">Full name</label><input id="name" name="name" placeholder="Your full name" value="<?= old('name') ?>"></div>
<div class="form-group"><label for="email">Email</label><input type="email" id="email" name="email" placeholder="name@example.com" value="<?= old('email') ?>"></div>
<div class="form-group"><label for="phone">Phone number</label><input type="tel" id="phone" name="phone" placeholder="Phone number" value="<?= old('phone') ?>"></div>
<div class="form-group"><label for="password">Password</label><input type="password" id="password" name="password" placeholder="At least 6 characters"></div>
<div class="form-group"><label for="password2">Confirm password</label><input type="password" id="password2" name="password2"></div>
<button type="submit">Create Account</button>
<p class="small" style="margin-top:12px">Already registered? <a href="login.php">Login</a>.</p>
</form></section>
<?php
unset($_SESSION['old']);
include __DIR__ . '/../includes/footer.php';
?>
