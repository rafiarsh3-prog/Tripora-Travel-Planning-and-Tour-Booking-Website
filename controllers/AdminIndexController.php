<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Destination.php';
require_once __DIR__ . '/../models/TourPackage.php';
require_once __DIR__ . '/../models/Announcement.php';
require_once __DIR__ . '/../models/SiteInfo.php';
require_once __DIR__ . '/../models/Booking.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Room.php';
require_once __DIR__ . '/../models/Vehicle.php';

require_role('Administrator');
set_tab();
$me = current_user();

$allUsers = user_all();
$staff = array();                       // guides, hotel managers, transport providers
foreach ($allUsers as $u) {
    if ($u['role'] !== 'Traveler' && $u['role'] !== 'Administrator') {
        $staff[] = $u;
    }
}

$_SESSION['view'] = array(
    'role'         => 'Administrator',
    'users'        => $allUsers,
    'staff'        => $staff,
    'destinations' => dest_all(),
    'packages'     => pkg_all(),
    'bookings'     => booking_all(),
    'assignable'   => booking_assignable(),
    'guides'       => user_byRole('Tour Guide', true),
    'announcements'=> ann_all(),
    'site'         => site_get(),
    'profile'      => user_findById($me['id']),
    'stats'        => array(
        'users'    => user_count(),
        'bookings' => booking_count(),
        'pending'  => booking_countPending(),
        'packages' => count(pkg_all()),
        'hotels'   => hotel_countNamed(),
        'rooms'    => room_count(),
        'providers'=> veh_ownerCount(),
        'vehicles' => veh_count()
    )
);

header("Location: ../views/admin-dashboard.php");
exit();
?>
