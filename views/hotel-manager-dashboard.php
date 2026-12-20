<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('Hotel Manager');
if (empty($_SESSION['view']) || $_SESSION['view']['role'] !== 'Hotel Manager') {
    header('Location: ../controllers/HotelIndexController.php');
    exit();
}
$d    = $_SESSION['view'];
$h    = $d['hotel'];
$act  = '../controllers/HotelController.php';
$menu = array('hHotel' => 'Hotel Information', 'hRooms' => 'Rooms, Prices & Availability');
$tab  = active_tab(array_keys($menu));

$pageTitle = 'Hotel Manager Portal';
$roleTag   = 'Hotel Manager';
include __DIR__ . '/../includes/portal_top.php';
?>
<div class="portal"><aside class="sidebar">
<?php sidebar_buttons($menu, $tab); ?>
</aside><main class="main">

<!-- ================= HOTEL INFORMATION ================= -->
<section id="hHotel" class="panel-page<?= panel_class('hHotel', $tab) ?>"><h2>Hotel Information</h2>
<div class="panel"><h3>Current profile (shown to travelers)</h3>
<?php if ($h['name'] !== '') { ?>
<div class="muted"><strong><?= e($h['name']) ?></strong><br><?= e($h['address']) ?><br><?= e($h['phone']) ?><br><?= e($h['description']) ?></div>
<?php } else { ?><div class="muted">No hotel information yet.</div><?php } ?>
</div>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 1 · Hotel profile</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="hotel_save">
<div class="row2"><div class="form-group"><label for="hName">Hotel name *</label><input id="hName" name="name" value="<?= e($h['name']) ?>"></div><div class="form-group"><label for="hPhone">Contact phone *</label><input id="hPhone" name="phone" value="<?= e($h['phone']) ?>"></div></div>
<div class="form-group"><label for="hAddr">Address *</label><input id="hAddr" name="address" value="<?= e($h['address']) ?>"></div>
<div class="form-group"><label for="hDesc">Description *</label><textarea id="hDesc" name="description"><?= e($h['description']) ?></textarea></div>
<button type="submit">Save Hotel</button></form></section>

<!-- ================= ROOMS ================= -->
<section id="hRooms" class="panel-page<?= panel_class('hRooms', $tab) ?>"><h2>Rooms, Prices &amp; Availability</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 2 · Add room</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="room_add">
<div class="row2"><div class="form-group"><label for="rType">Room type *</label><input id="rType" name="type" placeholder="e.g. Deluxe Double"></div><div class="form-group"><label for="rCap">Capacity *</label><input type="number" id="rCap" name="capacity" min="1" value="2"></div></div>
<div class="row2"><div class="form-group"><label for="rPrice">Price / night (৳) *</label><input type="number" id="rPrice" name="price" min="1"></div>
<div class="form-group"><label for="rAvail">Availability</label><select id="rAvail" name="available"><option value="1">Available</option><option value="0">Unavailable</option></select></div></div>
<button type="submit">Add Room</button></form>
<div class="panel"><h3>My rooms</h3><div class="table-wrap"><table><thead><tr><th>Room</th><th>Capacity</th><th>Price</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($d['rooms'] as $r) { ?>
<tr><td><?= e($r['room_type']) ?></td><td><?= (int)$r['capacity'] ?></td><td><?= money($r['price']) ?></td><td><?= badge($r['available'] ? 'Available' : 'Unavailable') ?></td>
<td><div class="row-actions">
<?php post_button($act, 'room_toggle', $r['id'], 'Toggle availability', 'light'); ?>
<form method="post" action="<?= e($act) ?>" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="room_price"><input type="hidden" name="id" value="<?= (int)$r['id'] ?>"><input type="number" name="price" min="1" value="<?= (int)$r['price'] ?>"><button type="submit" class="mini light">Edit price</button></form>
<?php post_button($act, 'room_delete', $r['id'], 'Delete', '', 'Delete this room?'); ?>
</div></td></tr>
<?php } if (!$d['rooms']) { echo '<tr><td colspan="5">No rooms yet.</td></tr>'; } ?>
</tbody></table></div></div></section>

</main></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
