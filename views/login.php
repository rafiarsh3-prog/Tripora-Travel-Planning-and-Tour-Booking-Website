<?php
require_once __DIR__ . '/../includes/functions.php';

// already logged in? go straight to the portal
$u = current_user();
if ($u) {
    header('Location: ../controllers/' . role_controller($u['role']));
    exit();
}

// values remembered by the cookie (setcookie in LoginController)
$savedEmail = isset($_COOKIE['tripora_email']) ? $_COOKIE['tripora_email'] : '';
$savedRole  = isset($_COOKIE['tripora_role'])  ? $_COOKIE['tripora_role']  : 'Traveler';

$pageTitle = 'Login';
include __DIR__ . '/../includes/header.php';
?>
<section class="page-banner"><h1>Portal Login</h1><p>Select your role and sign in.</p></section>
<section class="content">
<form class="form-box" method="post" action="../controllers/LoginController.php" novalidate>
<h2>Login</h2>
<?= csrf_field() ?>
<div class="form-group"><label for="email">Email</label><input type="email" id="email" name="email" placeholder="name@example.com" value="<?= e($savedEmail) ?>"></div>
<div class="form-group"><label for="password">Password</label><input type="password" id="password" name="password" placeholder="Password"></div>
<div class="form-group"><label for="role">Login as</label>
<select id="role" name="role">
<?php foreach (all_roles() as $r) { ?>
<option<?= $r === $savedRole ? ' selected' : '' ?>><?= e($r) ?></option>
<?php } ?>
</select></div>
<label class="checkline"><input type="checkbox" name="remember" value="1"<?= $savedEmail !== '' ? ' checked' : '' ?>> Remember my email on this computer</label>
<button type="submit">Login</button>
<p class="small" style="margin-top:12px">New traveler? <a href="register.php">Register here</a>.</p>
</form>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
