<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('Administrator');
if (empty($_SESSION['view']) || $_SESSION['view']['role'] !== 'Administrator') {
    header('Location: ../controllers/AdminIndexController.php');
    exit();
}
$d    = $_SESSION['view'];
$s    = $d['stats'];
$me   = current_user();
$act  = '../controllers/AdminController.php';
$menu = array('aHome' => 'Overview', 'aUsers' => 'Manage Users', 'aDest' => 'Destinations', 'aPack' => 'Tour Packages',
              'aBook' => 'Booking Requests', 'aGuide' => 'Staff Accounts', 'aSite' => 'Website Info', 'aProf' => 'My Account');
$tab = active_tab(array_keys($menu));

$pageTitle = 'Administrator Portal';
$roleTag   = 'Administrator';
include __DIR__ . '/../includes/portal_top.php';
?>
<div class="portal"><aside class="sidebar">
<?php sidebar_buttons($menu, $tab); ?>
</aside><main class="main">

<!-- ================= OVERVIEW ================= -->
<section id="aHome" class="panel-page<?= panel_class('aHome', $tab) ?>"><h2>Administrator Overview</h2>
<div class="stats four">
<div class="stat"><span class="muted">Total users</span><strong><?= (int)$s['users'] ?></strong></div>
<div class="stat"><span class="muted">Booking requests</span><strong><?= (int)$s['bookings'] ?></strong></div>
<div class="stat"><span class="muted">Pending</span><strong><?= (int)$s['pending'] ?></strong></div>
<div class="stat"><span class="muted">Tour packages</span><strong><?= (int)$s['packages'] ?></strong></div></div>
<div class="panel"><h3>Provider listings</h3><p class="muted"><?= (int)$s['hotels'] ?> hotel(s) with <?= (int)$s['rooms'] ?> room(s); <?= (int)$s['providers'] ?> transport provider(s) with <?= (int)$s['vehicles'] ?> vehicle(s).</p></div></section>

<!-- ================= MANAGE USERS ================= -->
<section id="aUsers" class="panel-page<?= panel_class('aUsers', $tab) ?>"><h2>Manage Users</h2>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Action</th></tr></thead><tbody>
<?php foreach ($d['users'] as $u) { ?>
<tr><td><?= e($u['name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= badge($u['active'] ? 'Active' : 'Inactive') ?></td>
<td><div class="row-actions">
<?php if ((int)$u['id'] !== (int)$me['id']) { post_button($act, 'user_toggle', $u['id'], $u['active'] ? 'Deactivate' : 'Activate', 'light'); } ?>
<?php if ($u['role'] !== 'Administrator') { post_button($act, 'user_delete', $u['id'], 'Remove', '', 'Remove this user?'); } ?>
</div></td></tr>
<?php } ?>
</tbody></table></div></div></section>

<!-- ================= DESTINATIONS ================= -->
<section id="aDest" class="panel-page<?= panel_class('aDest', $tab) ?>"><h2>Destinations</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 1 · Add destination</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="dest_add">
<div class="row2"><div class="form-group"><label for="dName">Name *</label><input id="dName" name="name"></div><div class="form-group"><label for="dLoc">Location *</label><input id="dLoc" name="location"></div></div>
<div class="form-group"><label for="dImg">Image URL</label><input id="dImg" name="image" placeholder="https://..."></div>
<div class="form-group"><label for="dDesc">Description *</label><textarea id="dDesc" name="desc"></textarea></div>
<button type="submit">Add Destination</button></form>
<div class="panel"><h3>All destinations</h3><ul class="item-list">
<?php foreach ($d['destinations'] as $x) { ?>
<li><span><strong><?= e($x['name']) ?></strong> — <?= e($x['location']) ?></span><?php post_button($act, 'dest_delete', $x['id'], 'Remove', '', 'Remove this destination?'); ?></li>
<?php } if (!$d['destinations']) { echo '<li><span class="muted">No destinations yet.</span></li>'; } ?>
</ul></div></section>

<!-- ================= TOUR PACKAGES ================= -->
<section id="aPack" class="panel-page<?= panel_class('aPack', $tab) ?>"><h2>Tour Packages</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 2 · Add tour package</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="pack_add">
<div class="form-group"><label for="pTitle">Package title *</label><input id="pTitle" name="title"></div>
<div class="row2"><div class="form-group"><label for="pDest">Destination *</label><select id="pDest" name="destination">
<?php foreach ($d['destinations'] as $x) { ?><option value="<?= (int)$x['id'] ?>"><?= e($x['name']) ?></option><?php } ?>
</select></div>
<div class="form-group"><label for="pDays">Duration (days) *</label><input type="number" id="pDays" name="days" min="1" value="2"></div></div>
<div class="row2"><div class="form-group"><label for="pPrice">Price (৳) *</label><input type="number" id="pPrice" name="price" min="1"></div>
<div class="form-group"><label for="pInc">Inclusions *</label><input id="pInc" name="inclusions"></div></div>
<button type="submit">Add Package</button></form>
<div class="panel"><h3>All packages</h3><div class="table-wrap"><table><thead><tr><th>Title</th><th>Destination</th><th>Days</th><th>Price</th><th>Action</th></tr></thead><tbody>
<?php foreach ($d['packages'] as $p) { ?>
<tr><td><?= e($p['title']) ?></td><td><?= e($p['destination_name']) ?></td><td><?= (int)$p['days'] ?></td><td><?= money($p['price']) ?></td>
<td><div class="row-actions">
<form method="post" action="<?= e($act) ?>" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="pack_price"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><input type="number" name="price" min="1" value="<?= (int)$p['price'] ?>"><button type="submit" class="mini light">Edit price</button></form>
<?php post_button($act, 'pack_delete', $p['id'], 'Remove', '', 'Remove this package?'); ?>
</div></td></tr>
<?php } if (!$d['packages']) { echo '<tr><td colspan="5">No packages yet.</td></tr>'; } ?>
</tbody></table></div></div></section>

<!-- ================= BOOKING REQUESTS ================= -->
<section id="aBook" class="panel-page<?= panel_class('aBook', $tab) ?>"><h2>Booking Requests</h2>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>ID</th><th>Traveler</th><th>Package</th><th>Date</th><th>People</th><th>Status</th><th>Guide</th><th>Action</th></tr></thead><tbody>
<?php foreach ($d['bookings'] as $b) { ?>
<tr><td><?= e(booking_ref($b['id'])) ?></td><td><?= e($b['traveler_name']) ?></td><td><?= e($b['package_title']) ?></td><td><?= e($b['travel_date']) ?></td><td><?= (int)$b['people'] ?></td><td><?= badge($b['status']) ?></td><td><?= $b['guide_name'] !== null ? e($b['guide_name']) : '-' ?></td>
<td><div class="row-actions">
<?php post_button($act, 'booking_status', $b['id'], 'Confirm', '', '', '<input type="hidden" name="status" value="Confirmed">'); ?>
<?php post_button($act, 'booking_status', $b['id'], 'Cancel', 'light', 'Cancel this booking?', '<input type="hidden" name="status" value="Cancelled">'); ?>
</div></td></tr>
<?php } if (!$d['bookings']) { echo '<tr><td colspan="8">No booking requests yet.</td></tr>'; } ?>
</tbody></table></div></div>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 3 · Assign tour guide</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="assign">
<div class="row2"><div class="form-group"><label for="asBooking">Confirmed booking *</label><select id="asBooking" name="booking">
<?php foreach ($d['assignable'] as $b) { ?><option value="<?= (int)$b['id'] ?>"><?= e(booking_ref($b['id'])) ?> – <?= e($b['traveler_name']) ?></option><?php } ?>
<?php if (!$d['assignable']) { echo '<option value="">No confirmed bookings</option>'; } ?>
</select></div>
<div class="form-group"><label for="asGuide">Tour guide *</label><select id="asGuide" name="guide">
<?php foreach ($d['guides'] as $g) { ?><option value="<?= (int)$g['id'] ?>"><?= e($g['name']) ?></option><?php } ?>
<?php if (!$d['guides']) { echo '<option value="">No guides</option>'; } ?>
</select></div></div>
<button type="submit">Assign Guide</button></form></section>

<!-- ================= STAFF ACCOUNTS ================= -->
<section id="aGuide" class="panel-page<?= panel_class('aGuide', $tab) ?>"><h2>Staff Accounts</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 4 · Add tour guide / hotel manager / transport provider</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="staff_add">
<div class="row2"><div class="form-group"><label for="gName">Full name *</label><input id="gName" name="name"></div><div class="form-group"><label for="gPhone">Phone *</label><input id="gPhone" name="phone"></div></div>
<div class="row2"><div class="form-group"><label for="gEmail">Email *</label><input type="email" id="gEmail" name="email"></div><div class="form-group"><label for="gPass">Password *</label><input type="password" id="gPass" name="password"></div></div>
<div class="form-group"><label for="gRole">Role *</label><select id="gRole" name="role"><option>Tour Guide</option><option>Hotel Manager</option><option>Transport Provider</option></select></div>
<button type="submit">Create Account</button></form>
<div class="panel"><h3>Staff</h3><ul class="item-list">
<?php foreach ($d['staff'] as $u) { ?>
<li><span><?= e($u['name']) ?> · <?= e($u['role']) ?> · <?= e($u['email']) ?> · <?= e($u['phone']) ?></span></li>
<?php } if (!$d['staff']) { echo '<li><span class="muted">No staff accounts yet.</span></li>'; } ?>
</ul></div></section>

<!-- ================= WEBSITE INFO ================= -->
<section id="aSite" class="panel-page<?= panel_class('aSite', $tab) ?>"><h2>Website Information</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 5 · Announcement &amp; contact info</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="site_save">
<div class="form-group"><label for="annText">New announcement (shown on home page)</label><input id="annText" name="announcement"></div>
<div class="row2"><div class="form-group"><label for="ctEmail">Contact email *</label><input type="email" id="ctEmail" name="contact_email" value="<?= e($d['site']['contact_email']) ?>"></div><div class="form-group"><label for="ctPhone">Contact phone *</label><input id="ctPhone" name="contact_phone" value="<?= e($d['site']['contact_phone']) ?>"></div></div>
<button type="submit">Save</button></form>
<div class="panel"><h3>Contact</h3><p class="muted"><?= e($d['site']['contact_email']) ?> · <?= e($d['site']['contact_phone']) ?></p>
<h3 style="margin-top:14px">Announcements</h3><ul class="item-list">
<?php foreach ($d['announcements'] as $a) { ?>
<li><span><?= e($a['message']) ?></span><?php post_button($act, 'ann_delete', $a['id'], 'Remove'); ?></li>
<?php } if (!$d['announcements']) { echo '<li><span class="muted">No announcements.</span></li>'; } ?>
</ul></div></section>

<!-- ================= MY ACCOUNT ================= -->
<section id="aProf" class="panel-page<?= panel_class('aProf', $tab) ?>"><h2>My Account</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 6 · Update my details</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="profile">
<div class="form-group"><label for="pfName">Full name *</label><input id="pfName" name="name" value="<?= e($d['profile']['name']) ?>"></div>
<div class="form-group"><label for="pfPhone">Phone *</label><input id="pfPhone" name="phone" value="<?= e($d['profile']['phone']) ?>"></div>
<div class="form-group"><label for="pfPass">New password (leave blank to keep)</label><input type="password" id="pfPass" name="password"></div>
<button type="submit">Save</button></form>
<div class="panel"><p class="muted"><?= e($d['profile']['name']) ?> · <?= e($d['profile']['email']) ?> · <?= e($d['profile']['phone']) ?></p></div></section>

</main></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
