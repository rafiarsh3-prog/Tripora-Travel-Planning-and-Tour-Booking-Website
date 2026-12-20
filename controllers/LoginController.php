<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_ok()) {
    flash('err', 'Something went wrong. Please try again.');
    header('Location: LoginIndexController.php');
    exit();
}

$email    = strtolower(post('email'));
$password = isset($_POST['password']) ? $_POST['password'] : '';
$role     = post('role');
$remember = isset($_POST['remember']);

// ----- validation -----
if ($email === '' || $password === '') {
    flash('err', 'Email and password are required.');
    header('Location: LoginIndexController.php');
    exit();
}
if (!is_email($email)) {
    flash('err', 'Please enter a valid email address.');
    header('Location: LoginIndexController.php');
    exit();
}
if (!in_array($role, all_roles(), true)) {
    flash('err', 'Please choose a valid role.');
    header('Location: LoginIndexController.php');
    exit();
}

// ----- check MySQL -----
$user = user_login($email, $password, $role);

if (!$user) {
    flash('err', 'Invalid email, password or role.');
    header('Location: LoginIndexController.php');
    exit();
}
if ((int)$user['active'] !== 1) {
    flash('err', 'This account is deactivated. Contact the administrator.');
    header('Location: LoginIndexController.php');
    exit();
}

// ----- success: session + cookie -----
session_regenerate_id(true);
$_SESSION['user'] = array('id' => (int)$user['id'], 'name' => $user['name'], 'role' => $user['role']);
unset($_SESSION['tab'], $_SESSION['view']);
remember_login($email, $role, $remember);

header('Location: ' . role_controller($user['role']));
exit();
?>
