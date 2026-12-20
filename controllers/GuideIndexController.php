<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/GuideAvailability.php';
require_once __DIR__ . '/../models/TourNote.php';

require_role('Tour Guide');
set_tab();

$me    = current_user();
$tours = booking_byGuide($me['id']);

// "View" button on an assigned tour:  ?tour=ID
$detail = null;
if (is_pos_int(query('tour'))) {
    foreach ($tours as $t) {
        if ((int)$t['id'] === (int)query('tour')) { $detail = $t; }
    }
}

$_SESSION['view'] = array(
    'role'   => 'Tour Guide',
    'tours'  => $tours,
    'detail' => $detail,
    'notes'  => note_byGuide($me['id']),
    'avail'  => av_byGuide($me['id']),
    'profile'=> user_findById($me['id'])
);

header("Location: ../views/guide-dashboard.php");
exit();
?>
