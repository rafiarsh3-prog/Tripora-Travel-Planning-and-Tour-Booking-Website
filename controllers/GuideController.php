<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/profile.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/GuideAvailability.php';
require_once __DIR__ . '/../models/TourNote.php';

guard_post('Tour Guide');
$me     = current_user();
$action = post('action');

// the tour must be confirmed and assigned to THIS guide
function my_tour($id, $guideId) {
    $b = is_pos_int($id) ? booking_find((int)$id) : null;
    if ($b && (int)$b['guide_id'] === (int)$guideId && $b['status'] === 'Confirmed') {
        return $b;
    }
    return null;
}

switch ($action) {

    case 'status':
        $status = post('status');
        if (!my_tour(post('tour'), $me['id'])) {
            finish('Tour Guide', 'gStatus', 'err', 'Choose one of your assigned tours.');
        }
        if (!in_array($status, array('Ongoing', 'Completed'), true)) {
            finish('Tour Guide', 'gStatus', 'err', 'Choose a valid status.');
        }
        booking_setTourStatus((int)post('tour'), $me['id'], $status);
        finish('Tour Guide', 'gStatus', 'ok', 'Tour marked ' . $status . '.');
        break;

    case 'note_add':
        $text = post('note');
        if (!my_tour(post('tour'), $me['id'])) {
            finish('Tour Guide', 'gNotes', 'err', 'Choose one of your assigned tours.');
        }
        if ($text === '') {
            finish('Tour Guide', 'gNotes', 'err', 'Please write a note.');
        }
        if (strlen($text) > 500) {
            finish('Tour Guide', 'gNotes', 'err', 'Note is too long (max 500 characters).');
        }
        note_add((int)post('tour'), $me['id'], $text);
        finish('Tour Guide', 'gNotes', 'ok', 'Note added.');
        break;

    case 'note_delete':
        if (is_pos_int(post('id'))) {
            note_delete((int)post('id'), $me['id']);
        }
        finish('Tour Guide', 'gNotes', 'ok', 'Note deleted.');
        break;

    case 'avail_add':
        $date = post('date');
        if ($date === '') {
            finish('Tour Guide', 'gAvail', 'err', 'Please choose a date.');
        }
        if (!is_future_date($date)) {
            finish('Tour Guide', 'gAvail', 'err', 'Choose today or a future date.');
        }
        if (av_add($me['id'], $date)) {
            finish('Tour Guide', 'gAvail', 'ok', 'Date added.');
        }
        finish('Tour Guide', 'gAvail', 'err', 'Date already added.');
        break;

    case 'avail_delete':
        if (is_pos_int(post('id'))) {
            av_delete((int)post('id'), $me['id']);
        }
        finish('Tour Guide', 'gAvail', 'ok', 'Date removed.');
        break;

    case 'profile':
        handle_profile('Tour Guide', 'gProf');
        break;

    default:
        finish('Tour Guide', null, 'err', 'Unknown action.');
}
?>
