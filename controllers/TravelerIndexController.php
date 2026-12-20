<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Destination.php';
require_once __DIR__ . '/../models/TourPackage.php';
require_once __DIR__ . '/../models/Announcement.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Route.php';
require_once __DIR__ . '/../models/Itinerary.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Review.php';

require_role('Traveler');
set_tab();

$me = current_user();
$q  = query('q');                       // search box on the Destinations panel

// load everything this portal needs from MySQL, keep it in the session, show the view
$_SESSION['view'] = array(
    'role'         => 'Traveler',
    'q'            => $q,
    'announcement' => ann_latest(),
    'destinations' => dest_search($q),
    'packages'     => pkg_search($q),
    'allPackages'  => pkg_all(),
    'rooms'        => room_allPublic(),
    'routes'       => route_allPublic(),
    'itinerary'    => itin_byUser($me['id']),
    'bookings'     => booking_byTraveler($me['id']),
    'reviewable'   => booking_reviewable($me['id']),
    'reviews'      => rev_byUser($me['id']),
    'profile'      => user_findById($me['id'])
);

header("Location: ../views/traveler-dashboard.php");
exit();
?>
