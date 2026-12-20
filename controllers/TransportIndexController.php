<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Vehicle.php';
require_once __DIR__ . '/../models/Route.php';

require_role('Transport Provider');
set_tab();

$me = current_user();

$_SESSION['view'] = array(
    'role'     => 'Transport Provider',
    'vehicles' => veh_byOwner($me['id']),
    'routes'   => route_byOwner($me['id'])
);

header("Location: ../views/transport-provider-dashboard.php");
exit();
?>
