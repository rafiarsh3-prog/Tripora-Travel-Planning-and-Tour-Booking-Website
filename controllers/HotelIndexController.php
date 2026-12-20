<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Room.php';

require_role('Hotel Manager');
set_tab();

$me    = current_user();
$hotel = hotel_forOwner($me['id']);        // creates an empty hotel row the first time

$_SESSION['view'] = array(
    'role'  => 'Hotel Manager',
    'hotel' => $hotel,
    'rooms' => room_byHotel($hotel['id'])
);

header("Location: ../views/hotel-manager-dashboard.php");
exit();
?>
