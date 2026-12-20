<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/profile.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Destination.php';
require_once __DIR__ . '/../models/TourPackage.php';
require_once __DIR__ . '/../models/Announcement.php';
require_once __DIR__ . '/../models/SiteInfo.php';
require_once __DIR__ . '/../models/Booking.php';

guard_post('Administrator');
$me     = current_user();
$action = post('action');

switch ($action) {

    // ---------- manage users ----------
    case 'user_toggle':
        $target = is_pos_int(post('id')) ? user_findById((int)post('id')) : null;
        if (!$target) {
            finish('Administrator', 'aUsers', 'err', 'User not found.');
        }
        if ((int)$target['id'] === (int)$me['id']) {
            finish('Administrator', 'aUsers', 'err', 'You cannot deactivate your own account.');
        }
        user_setActive((int)$target['id'], $target['active'] ? 0 : 1);
        finish('Administrator', 'aUsers', 'ok', 'User status updated.');
        break;

    case 'user_delete':
        $target = is_pos_int(post('id')) ? user_findById((int)post('id')) : null;
        if (!$target) {
            finish('Administrator', 'aUsers', 'err', 'User not found.');
        }
        if ($target['role'] === 'Administrator') {
            finish('Administrator', 'aUsers', 'err', 'Administrator accounts cannot be removed.');
        }
        if (user_delete((int)$target['id'])) {
            finish('Administrator', 'aUsers', 'ok', 'User removed.');
        }
        finish('Administrator', 'aUsers', 'err', 'Could not remove the user.');
        break;

    // ---------- destinations ----------
    case 'dest_add':
        $name = post('name'); $loc = post('location'); $desc = post('desc'); $img = post('image');
        if ($name === '' || $loc === '' || $desc === '') {
            finish('Administrator', 'aDest', 'err', 'Name, location and description are required.');
        }
        if (strlen($name) > 100 || strlen($loc) > 120) {
            finish('Administrator', 'aDest', 'err', 'Name or location is too long.');
        }
        if ($img === '') {
            $img = 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?w=700';
        } elseif (!is_url($img) || strlen($img) > 500) {
            finish('Administrator', 'aDest', 'err', 'Image URL must start with http:// or https://');
        }
        if (dest_add($name, $loc, $desc, $img)) {
            finish('Administrator', 'aDest', 'ok', 'Destination added.');
        }
        finish('Administrator', 'aDest', 'err', 'Could not add the destination.');
        break;

    case 'dest_delete':
        if (!is_pos_int(post('id'))) {
            finish('Administrator', 'aDest', 'err', 'Destination not found.');
        }
        if (dest_packageCount((int)post('id')) > 0) {
            finish('Administrator', 'aDest', 'err', 'Remove the packages of this destination first.');
        }
        dest_delete((int)post('id'));
        finish('Administrator', 'aDest', 'ok', 'Destination removed.');
        break;

    // ---------- tour packages ----------
    case 'pack_add':
        $title = post('title'); $destId = post('destination'); $days = post('days');
        $price = post('price'); $inc = post('inclusions');
        if ($title === '' || $destId === '' || $days === '' || $price === '' || $inc === '') {
            finish('Administrator', 'aPack', 'err', 'All package fields are required.');
        }
        if (!is_pos_int($destId) || !dest_find((int)$destId)) {
            finish('Administrator', 'aPack', 'err', 'Please choose a destination.');
        }
        if (!is_pos_int($days) || !is_pos_int($price)) {
            finish('Administrator', 'aPack', 'err', 'Days and price must be positive numbers.');
        }
        if (strlen($title) > 120 || strlen($inc) > 255) {
            finish('Administrator', 'aPack', 'err', 'Title or inclusions is too long.');
        }
        if (pkg_add($title, (int)$destId, (int)$days, (int)$price, $inc)) {
            finish('Administrator', 'aPack', 'ok', 'Package added.');
        }
        finish('Administrator', 'aPack', 'err', 'Could not add the package.');
        break;

    case 'pack_price':
        if (!is_pos_int(post('id')) || !is_pos_int(post('price'))) {
            finish('Administrator', 'aPack', 'err', 'Price must be a positive number.');
        }
        pkg_updatePrice((int)post('id'), (int)post('price'));
        finish('Administrator', 'aPack', 'ok', 'Price updated.');
        break;

    case 'pack_delete':
        if (!is_pos_int(post('id'))) {
            finish('Administrator', 'aPack', 'err', 'Package not found.');
        }
        if (pkg_bookingCount((int)post('id')) > 0) {
            finish('Administrator', 'aPack', 'err', 'This package already has bookings, so it cannot be removed.');
        }
        pkg_delete((int)post('id'));
        finish('Administrator', 'aPack', 'ok', 'Package removed.');
        break;

    // ---------- booking requests ----------
    case 'booking_status':
        $status = post('status');
        if (!is_pos_int(post('id')) || !in_array($status, array('Confirmed', 'Cancelled'), true) || !booking_find((int)post('id'))) {
            finish('Administrator', 'aBook', 'err', 'Invalid booking or status.');
        }
        booking_setStatus((int)post('id'), $status);
        finish('Administrator', 'aBook', 'ok', 'Booking ' . strtolower($status) . '.');
        break;

    case 'assign':
        $bookingId = post('booking'); $guideId = post('guide');
        if ($bookingId === '' || $guideId === '') {
            finish('Administrator', 'aBook', 'err', 'Choose a confirmed booking and a guide.');
        }
        $b = is_pos_int($bookingId) ? booking_find((int)$bookingId) : null;
        if (!$b || $b['status'] !== 'Confirmed' || $b['tour_status'] === 'Completed') {
            finish('Administrator', 'aBook', 'err', 'Only confirmed, unfinished bookings can get a guide.');
        }
        $g = is_pos_int($guideId) ? user_findById((int)$guideId) : null;
        if (!$g || $g['role'] !== 'Tour Guide' || !$g['active']) {
            finish('Administrator', 'aBook', 'err', 'Please choose an active tour guide.');
        }
        booking_assignGuide((int)$bookingId, (int)$guideId);
        finish('Administrator', 'aBook', 'ok', 'Guide assigned — visible in the guide portal.');
        break;

    // ---------- create staff accounts ----------
    case 'staff_add':
        $name = post('name'); $phone = post('phone'); $email = strtolower(post('email'));
        $role = post('role');
        $pass = isset($_POST['password']) ? $_POST['password'] : '';
        if ($name === '' || $phone === '' || $email === '' || $pass === '') {
            finish('Administrator', 'aGuide', 'err', 'All fields are required.');
        }
        if (!in_array($role, array('Tour Guide', 'Hotel Manager', 'Transport Provider'), true)) {
            finish('Administrator', 'aGuide', 'err', 'Choose a valid role.');
        }
        if (strlen($name) < 3 || strlen($name) > 100) {
            finish('Administrator', 'aGuide', 'err', 'Name must be 3 to 100 characters.');
        }
        if (!is_email($email)) {
            finish('Administrator', 'aGuide', 'err', 'Invalid email address.');
        }
        if (!is_phone($phone)) {
            finish('Administrator', 'aGuide', 'err', 'Enter a valid phone number (7-15 digits).');
        }
        if (strlen($pass) < 6) {
            finish('Administrator', 'aGuide', 'err', 'Password must be at least 6 characters.');
        }
        if (user_findByEmail($email)) {
            finish('Administrator', 'aGuide', 'err', 'This email is already used.');
        }
        if (user_create($name, $email, normalize_phone($phone), $pass, $role)) {
            finish('Administrator', 'aGuide', 'ok', $role . ' account created.');
        }
        finish('Administrator', 'aGuide', 'err', 'Could not create the account.');
        break;

    // ---------- website information ----------
    case 'site_save':
        $email = post('contact_email'); $phone = post('contact_phone'); $ann = post('announcement');
        if ($email === '' || $phone === '') {
            finish('Administrator', 'aSite', 'err', 'Contact email and phone are required.');
        }
        if (!is_email($email) || !is_phone($phone)) {
            finish('Administrator', 'aSite', 'err', 'Enter a valid contact email and phone.');
        }
        if (strlen($ann) > 255) {
            finish('Administrator', 'aSite', 'err', 'Announcement is too long (max 255 characters).');
        }
        site_save($email, $phone);
        if ($ann !== '') {
            ann_add($ann);
        }
        finish('Administrator', 'aSite', 'ok', 'Website info saved.');
        break;

    case 'ann_delete':
        if (is_pos_int(post('id'))) {
            ann_delete((int)post('id'));
        }
        finish('Administrator', 'aSite', 'ok', 'Announcement removed.');
        break;

    // ---------- my account (name, phone, password) ----------
    case 'profile':
        handle_profile('Administrator', 'aProf');
        break;

    default:
        finish('Administrator', null, 'err', 'Unknown action.');
}
?>
