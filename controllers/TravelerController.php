<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/profile.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/TourPackage.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Route.php';
require_once __DIR__ . '/../models/Itinerary.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Review.php';

guard_post('Traveler');                 // login + POST + security token check
$me     = current_user();
$action = post('action');

switch ($action) {

    // ---------- itinerary planner ----------
    case 'itin_add':
        $title = post('title');
        $date  = post('date');
        $note  = post('note');
        if ($title === '' || $date === '') {
            finish('Traveler', 'pPlan', 'err', 'Activity and date are required.');
        }
        if (strlen($title) > 150 || strlen($note) > 255) {
            finish('Traveler', 'pPlan', 'err', 'Text is too long.');
        }
        if (!is_date($date)) {
            finish('Traveler', 'pPlan', 'err', 'Please choose a valid date.');
        }
        if (itin_add($me['id'], $title, $date, $note)) {
            finish('Traveler', 'pPlan', 'ok', 'Added to your itinerary.');
        }
        finish('Traveler', 'pPlan', 'err', 'Could not save the item.');
        break;

    case 'itin_edit':
        $id    = post('id');
        $title = post('title');
        if (!is_pos_int($id) || $title === '' || strlen($title) > 150) {
            finish('Traveler', 'pPlan', 'err', 'Enter a title (max 150 characters).');
        }
        itin_updateTitle((int)$id, $me['id'], $title);
        finish('Traveler', 'pPlan', 'ok', 'Itinerary item updated.');
        break;

    case 'itin_delete':
        if (is_pos_int(post('id'))) {
            itin_delete((int)post('id'), $me['id']);
        }
        finish('Traveler', 'pPlan', 'ok', 'Item removed.');
        break;

    // ---------- budget planner (calculated here, nothing is saved) ----------
    case 'budget':
        $pkgId   = post('package');
        $people  = post('people');
        $nights  = post('nights') === '' ? '0' : post('nights');
        $roomId  = post('room')   === '' ? '0' : post('room');
        $routeId = post('route')  === '' ? '0' : post('route');
        $other   = post('other')  === '' ? '0' : post('other');

        $pkg = is_pos_int($pkgId) ? pkg_find((int)$pkgId) : null;
        if (!$pkg) {
            finish('Traveler', 'pBudget', 'err', 'Please choose a tour package.');
        }
        if (!is_pos_int($people)) {
            finish('Traveler', 'pBudget', 'err', 'Travelers must be 1 or more.');
        }
        if (!is_nonneg_int($nights) || !is_nonneg_int($other)) {
            finish('Traveler', 'pBudget', 'err', 'Nights and other costs must be 0 or more.');
        }
        $room  = ($roomId  !== '0') ? room_find((int)$roomId)   : null;
        $route = ($routeId !== '0') ? route_find((int)$routeId) : null;
        if (($roomId !== '0' && !$room) || ($routeId !== '0' && !$route)) {
            finish('Traveler', 'pBudget', 'err', 'Please choose a valid room and route.');
        }

        $n = (int)$people;
        $_SESSION['budget'] = array(
            'people'  => $n,
            'price'   => (int)$pkg['price'],
            'package' => (int)$pkg['price'] * $n,
            'nights'  => (int)$nights,
            'hotel'   => $room  ? (int)$room['price'] * (int)$nights : 0,
            'trans'   => $route ? (int)$route['fare'] * $n : 0,
            'other'   => (int)$other
        );
        $b = $_SESSION['budget'];
        $_SESSION['budget']['total'] = $b['package'] + $b['hotel'] + $b['trans'] + $b['other'];
        finish('Traveler', 'pBudget', 'ok', 'Estimate calculated.');
        break;

    // ---------- booking request ----------
    case 'book':
        $pkgId  = post('package');
        $date   = post('date');
        $people = post('people');
        $note   = post('note');
        if ($pkgId === '' || $date === '' || $people === '') {
            finish('Traveler', 'pBook', 'err', 'Package, date and number of travelers are required.');
        }
        if (!is_pos_int($pkgId) || !pkg_find((int)$pkgId)) {
            finish('Traveler', 'pBook', 'err', 'Please choose a valid package.');
        }
        if (!is_pos_int($people) || (int)$people > 100) {
            finish('Traveler', 'pBook', 'err', 'Travelers must be between 1 and 100.');
        }
        if (!is_future_date($date)) {
            finish('Traveler', 'pBook', 'err', 'Please choose today or a future date.');
        }
        if (strlen($note) > 500) {
            finish('Traveler', 'pBook', 'err', 'Special request is too long (max 500 characters).');
        }
        if (booking_create($me['id'], (int)$pkgId, $date, (int)$people, $note)) {
            finish('Traveler', 'pMy', 'ok', 'Booking request submitted (Pending).');
        }
        finish('Traveler', 'pBook', 'err', 'Could not submit the request.');
        break;

    case 'booking_cancel':
        if (is_pos_int(post('id')) && booking_cancelByTraveler((int)post('id'), $me['id']) > 0) {
            finish('Traveler', 'pMy', 'ok', 'Request cancelled.');
        }
        finish('Traveler', 'pMy', 'err', 'Only pending requests can be cancelled.');
        break;

    // ---------- reviews ----------
    case 'review_add':
        $bookingId = post('booking');
        $rating    = post('rating');
        $text      = post('text');
        if ($bookingId === '' || $text === '') {
            finish('Traveler', 'pReview', 'err', 'Choose a tour and write your review.');
        }
        if (!is_pos_int($rating) || (int)$rating > 5) {
            finish('Traveler', 'pReview', 'err', 'Rating must be from 1 to 5.');
        }
        if (strlen($text) < 3 || strlen($text) > 500) {
            finish('Traveler', 'pReview', 'err', 'Review must be 3 to 500 characters.');
        }
        $allowed = false;                                  // only completed + not yet reviewed
        foreach (booking_reviewable($me['id']) as $b) {
            if ((string)$b['id'] === $bookingId) { $allowed = true; }
        }
        if (!$allowed) {
            finish('Traveler', 'pReview', 'err', 'You can only review your completed tours once.');
        }
        if (rev_add($me['id'], (int)$bookingId, (int)$rating, $text)) {
            finish('Traveler', 'pReview', 'ok', 'Review submitted.');
        }
        finish('Traveler', 'pReview', 'err', 'Could not save the review.');
        break;

    case 'review_delete':
        if (is_pos_int(post('id'))) {
            rev_delete((int)post('id'), $me['id']);
        }
        finish('Traveler', 'pReview', 'ok', 'Review deleted.');
        break;

    // ---------- profile ----------
    case 'profile':
        handle_profile('Traveler', 'pProfile');
        break;

    default:
        finish('Traveler', null, 'err', 'Unknown action.');
}
?>
