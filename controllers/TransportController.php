<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Vehicle.php';
require_once __DIR__ . '/../models/Route.php';

guard_post('Transport Provider');
$me     = current_user();
$action = post('action');

switch ($action) {

    // ---------- vehicles ----------
    case 'veh_add':
        $type = post('type'); $cap = post('capacity'); $plate = post('plate'); $avail = post('available');
        if ($type === '' || $cap === '' || $plate === '') {
            finish('Transport Provider', 'tVeh', 'err', 'Type, capacity and plate are required.');
        }
        if (strlen($type) > 60 || strlen($plate) > 60) {
            finish('Transport Provider', 'tVeh', 'err', 'Type or plate is too long.');
        }
        if (!is_pos_int($cap)) {
            finish('Transport Provider', 'tVeh', 'err', 'Capacity must be a positive number.');
        }
        if (veh_add($me['id'], $type, (int)$cap, $plate, $avail === '0' ? 0 : 1)) {
            finish('Transport Provider', 'tVeh', 'ok', 'Vehicle added.');
        }
        finish('Transport Provider', 'tVeh', 'err', 'Could not add the vehicle.');
        break;

    case 'veh_toggle':
        if (is_pos_int(post('id'))) {
            veh_toggle((int)post('id'), $me['id']);
        }
        finish('Transport Provider', 'tVeh', 'ok', 'Availability updated.');
        break;

    case 'veh_delete':
        if (is_pos_int(post('id'))) {
            veh_delete((int)post('id'), $me['id']);        // its routes are removed too
        }
        finish('Transport Provider', 'tVeh', 'ok', 'Vehicle deleted.');
        break;

    // ---------- routes & fares ----------
    case 'route_add':
        $from = post('origin'); $to = post('destination'); $fare = post('fare'); $vehId = post('vehicle');
        if ($from === '' || $to === '' || $fare === '' || $vehId === '') {
            finish('Transport Provider', 'tRoute', 'err', 'From, To, fare and vehicle are required.');
        }
        if (strlen($from) > 80 || strlen($to) > 80) {
            finish('Transport Provider', 'tRoute', 'err', 'Place name is too long.');
        }
        if (strtolower($from) === strtolower($to)) {
            finish('Transport Provider', 'tRoute', 'err', 'From and To must be different.');
        }
        if (!is_pos_int($fare)) {
            finish('Transport Provider', 'tRoute', 'err', 'Fare must be a positive number.');
        }
        if (!is_pos_int($vehId) || !veh_find((int)$vehId, $me['id'])) {
            finish('Transport Provider', 'tRoute', 'err', 'Please choose one of your vehicles.');
        }
        if (route_add($me['id'], $from, $to, (int)$fare, (int)$vehId)) {
            finish('Transport Provider', 'tRoute', 'ok', 'Route added.');
        }
        finish('Transport Provider', 'tRoute', 'err', 'Could not add the route.');
        break;

    case 'route_fare':
        if (!is_pos_int(post('id')) || !is_pos_int(post('fare'))) {
            finish('Transport Provider', 'tRoute', 'err', 'Fare must be a positive number.');
        }
        route_updateFare((int)post('id'), $me['id'], (int)post('fare'));
        finish('Transport Provider', 'tRoute', 'ok', 'Fare updated.');
        break;

    case 'route_delete':
        if (is_pos_int(post('id'))) {
            route_delete((int)post('id'), $me['id']);
        }
        finish('Transport Provider', 'tRoute', 'ok', 'Route deleted.');
        break;

    default:
        finish('Transport Provider', null, 'err', 'Unknown action.');
}
?>
