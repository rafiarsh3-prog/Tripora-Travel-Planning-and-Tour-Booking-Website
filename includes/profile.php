<?php
// Shared "update my profile" action (used by Traveler and Tour Guide controllers)
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';

function handle_profile($role, $tab) {
    $me    = current_user();
    $name  = post('name');
    $phone = post('phone');
    $pass  = isset($_POST['password']) ? $_POST['password'] : '';

    if ($name === '' || $phone === '') {
        finish($role, $tab, 'err', 'Name and phone are required.');
    }
    if (strlen($name) < 3 || strlen($name) > 100) {
        finish($role, $tab, 'err', 'Name must be 3 to 100 characters.');
    }
    if (!is_phone($phone)) {
        finish($role, $tab, 'err', 'Enter a valid phone number (7-15 digits).');
    }
    if ($pass !== '' && strlen($pass) < 6) {
        finish($role, $tab, 'err', 'New password must be at least 6 characters.');
    }
    if (user_updateProfile($me['id'], $name, normalize_phone($phone), $pass)) {
        $_SESSION['user']['name'] = $name;            // keep the session in step
        finish($role, $tab, 'ok', 'Profile saved.');
    }
    finish($role, $tab, 'err', 'Could not save your profile.');
}
