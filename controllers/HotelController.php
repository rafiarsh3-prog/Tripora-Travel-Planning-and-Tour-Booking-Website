<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Hotel.php';
require_once __DIR__ . '/../models/Room.php';

guard_post('Hotel Manager');
$me     = current_user();
$hotel  = hotel_forOwner($me['id']);
$action = post('action');

switch ($action) {

    case 'hotel_save':
        $name = post('name'); $phone = post('phone'); $addr = post('address'); $desc = post('description');
        if ($name === '' || $phone === '' || $addr === '' || $desc === '') {
            finish('Hotel Manager', 'hHotel', 'err', 'All hotel fields are required.');
        }
        if (strlen($name) > 120 || strlen($addr) > 200 || strlen($desc) > 500) {
            finish('Hotel Manager', 'hHotel', 'err', 'One of the fields is too long.');
        }
        if (!is_phone($phone)) {
            finish('Hotel Manager', 'hHotel', 'err', 'Enter a valid phone number (7-15 digits).');
        }
        hotel_save($me['id'], $name, normalize_phone($phone), $addr, $desc);
        finish('Hotel Manager', 'hHotel', 'ok', 'Hotel information saved.');
        break;

    case 'room_add':
        $type = post('type'); $cap = post('capacity'); $price = post('price'); $avail = post('available');
        if ($type === '' || $cap === '' || $price === '') {
            finish('Hotel Manager', 'hRooms', 'err', 'Room type, capacity and price are required.');
        }
        if (strlen($type) > 80) {
            finish('Hotel Manager', 'hRooms', 'err', 'Room type is too long.');
        }
        if (!is_pos_int($cap) || !is_pos_int($price)) {
            finish('Hotel Manager', 'hRooms', 'err', 'Capacity and price must be positive numbers.');
        }
        if (room_add($hotel['id'], $type, (int)$cap, (int)$price, $avail === '0' ? 0 : 1)) {
            finish('Hotel Manager', 'hRooms', 'ok', 'Room added.');
        }
        finish('Hotel Manager', 'hRooms', 'err', 'Could not add the room.');
        break;

    case 'room_toggle':
        if (is_pos_int(post('id'))) {
            room_toggle((int)post('id'), $hotel['id']);
        }
        finish('Hotel Manager', 'hRooms', 'ok', 'Availability updated.');
        break;

    case 'room_price':
        if (!is_pos_int(post('id')) || !is_pos_int(post('price'))) {
            finish('Hotel Manager', 'hRooms', 'err', 'Price must be a positive number.');
        }
        room_updatePrice((int)post('id'), $hotel['id'], (int)post('price'));
        finish('Hotel Manager', 'hRooms', 'ok', 'Price updated.');
        break;

    case 'room_delete':
        if (is_pos_int(post('id'))) {
            room_delete((int)post('id'), $hotel['id']);
        }
        finish('Hotel Manager', 'hRooms', 'ok', 'Room deleted.');
        break;

    default:
        finish('Hotel Manager', null, 'err', 'Unknown action.');
}
?>
