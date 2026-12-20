<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('Transport Provider');
if (empty($_SESSION['view']) || $_SESSION['view']['role'] !== 'Transport Provider') {
    header('Location: ../controllers/TransportIndexController.php');
    exit();
}
$d    = $_SESSION['view'];
$act  = '../controllers/TransportController.php';
$menu = array('tVeh' => 'Vehicles', 'tRoute' => 'Routes & Fares');
$tab  = active_tab(array_keys($menu));

$pageTitle = 'Transport Provider Portal';
$roleTag   = 'Transport Provider';
include __DIR__ . '/../includes/portal_top.php';
?>
<div class="portal"><aside class="sidebar">
<?php sidebar_buttons($menu, $tab); ?>
</aside><main class="main">

<!-- ================= VEHICLES ================= -->
<section id="tVeh" class="panel-page<?= panel_class('tVeh', $tab) ?>"><h2>Vehicles</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 1 · Add vehicle</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="veh_add">
<div class="row2"><div class="form-group"><label for="vType">Vehicle type *</label><input id="vType" name="type" placeholder="e.g. AC Bus"></div><div class="form-group"><label for="vCap">Capacity *</label><input type="number" id="vCap" name="capacity" min="1"></div></div>
<div class="row2"><div class="form-group"><label for="vPlate">Plate / description *</label><input id="vPlate" name="plate"></div>
<div class="form-group"><label for="vAvail">Availability</label><select id="vAvail" name="available"><option value="1">Available</option><option value="0">Unavailable</option></select></div></div>
<button type="submit">Add Vehicle</button></form>
<div class="panel"><h3>My vehicles</h3><div class="table-wrap"><table><thead><tr><th>Type</th><th>Capacity</th><th>Plate</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($d['vehicles'] as $v) { ?>
<tr><td><?= e($v['type']) ?></td><td><?= (int)$v['capacity'] ?></td><td><?= e($v['plate']) ?></td><td><?= badge($v['available'] ? 'Available' : 'Unavailable') ?></td>
<td><div class="row-actions">
<?php post_button($act, 'veh_toggle', $v['id'], 'Toggle availability', 'light'); ?>
<?php post_button($act, 'veh_delete', $v['id'], 'Delete', '', 'Routes using this vehicle will also be removed. Continue?'); ?>
</div></td></tr>
<?php } if (!$d['vehicles']) { echo '<tr><td colspan="5">No vehicles yet.</td></tr>'; } ?>
</tbody></table></div></div></section>

<!-- ================= ROUTES & FARES ================= -->
<section id="tRoute" class="panel-page<?= panel_class('tRoute', $tab) ?>"><h2>Routes &amp; Fares</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 2 · Add route &amp; fare</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="route_add">
<div class="row2"><div class="form-group"><label for="rFrom">From *</label><input id="rFrom" name="origin"></div><div class="form-group"><label for="rTo">To *</label><input id="rTo" name="destination"></div></div>
<div class="row2"><div class="form-group"><label for="rFare">Fare per person (৳) *</label><input type="number" id="rFare" name="fare" min="1"></div>
<div class="form-group"><label for="rVeh">Vehicle *</label><select id="rVeh" name="vehicle">
<?php foreach ($d['vehicles'] as $v) { ?><option value="<?= (int)$v['id'] ?>"><?= e($v['type']) ?> (<?= e($v['plate']) ?>)</option><?php } ?>
<?php if (!$d['vehicles']) { echo '<option value="">Add a vehicle first</option>'; } ?>
</select></div></div>
<button type="submit">Add Route</button></form>
<div class="panel"><h3>My routes</h3><div class="table-wrap"><table><thead><tr><th>Route</th><th>Vehicle</th><th>Fare</th><th>Action</th></tr></thead><tbody>
<?php foreach ($d['routes'] as $r) { ?>
<tr><td><?= e($r['origin']) ?> → <?= e($r['destination']) ?></td><td><?= e($r['vehicle_type']) ?></td><td><?= money($r['fare']) ?></td>
<td><div class="row-actions">
<form method="post" action="<?= e($act) ?>" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="route_fare"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="number" name="fare" min="1" value="<?= (int)$r['fare'] ?>"><button type="submit" class="mini light">Edit fare</button></form>
<?php post_button($act, 'route_delete', $r['id'], 'Delete', '', 'Delete this route?'); ?>
</div></td></tr>
<?php } if (!$d['routes']) { echo '<tr><td colspan="4">No routes yet.</td></tr>'; } ?>
</tbody></table></div></div></section>

</main></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
