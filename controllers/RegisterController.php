<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

function back_with_error($msg) {
    flash('err', $msg);
    header('Location: RegisterIndexController.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) {
    back_with_error('Something went wrong. Please try again.');
}

$name  = post('name');
$email = strtolower(post('email'));
$phone = post('phone');
$pass  = isset($_POST['password'])  ? $_POST['password']  : '';
$pass2 = isset($_POST['password2']) ? $_POST['password2'] : '';

// keep what was typed so the form can be re-filled after an error
$_SESSION['old'] = array('name' => $name, 'email' => $email, 'phone' => $phone);

// ----- validation -----
if ($name === '' || $email === '' || $phone === '' || $pass === '') {
    back_with_error('All fields are required.');
}
if (strlen($name) < 3 || strlen($name) > 100) {
    back_with_error('Name must be 3 to 100 characters.');
}
if (!is_email($email)) {
    back_with_error('Enter a valid email address.');
}
if (!is_phone($phone)) {
    back_with_error('Enter a valid phone number (7-15 digits).');
}
if (strlen($pass) < 6) {
    back_with_error('Password must be at least 6 characters.');
}
if ($pass !== $pass2) {
    back_with_error('Passwords do not match.');
}
if (user_findByEmail($email)) {
    back_with_error('This email is already registered.');
}

// ----- save into MySQL (role is always Traveler for self-registration) -----
if (user_create($name, $email, normalize_phone($phone), $pass, 'Traveler')) {
    unset($_SESSION['old']);
    flash('ok', 'Account created. You can login now.');
    header('Location: LoginIndexController.php');
    exit();
}
back_with_error('Could not create the account. Please try again.');
?>
