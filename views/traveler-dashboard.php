<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('Traveler');
if (empty($_SESSION['view']) || $_SESSION['view']['role'] !== 'Traveler') {
    header('Location: ../controllers/TravelerIndexController.php');
    exit();
}
$d    = $_SESSION['view'];
$act  = '../controllers/TravelerController.php';
$menu = array('pHome' => 'Overview', 'pBrowse' => 'Destinations & Packages', 'pStay' => 'Hotels & Transport',
              'pPlan' => 'Itinerary Planner', 'pBudget' => 'Budget Planner', 'pBook' => 'Booking Request',
              'pMy' => 'My Bookings', 'pReview' => 'Reviews', 'pProfile' => 'My Profile');
$tab = active_tab(array_keys($menu));

$pageTitle = 'Traveler Portal';
$roleTag   = 'Traveler Portal';
include __DIR__ . '/../includes/portal_top.php';
?>
<div class="portal"><aside class="sidebar">
<?php sidebar_buttons($menu, $tab); ?>
</aside><main class="main">

<!-- ================= OVERVIEW ================= -->
<section id="pHome" class="panel-page<?= panel_class('pHome', $tab) ?>"><h2>Traveler Overview</h2><p class="muted">Welcome to your travel workspace.</p>
<div class="stats four">
<div class="stat"><span class="muted">My bookings</span><strong><?= count($d['bookings']) ?></strong></div>
<div class="stat"><span class="muted">Itinerary items</span><strong><?= count($d['itinerary']) ?></strong></div>
<div class="stat"><span class="muted">Reviews given</span><strong><?= count($d['reviews']) ?></strong></div>
<div class="stat"><span class="muted">Packages available</span><strong><?= count($d['allPackages']) ?></strong></div></div>
<div class="panel"><h3>Announcement</h3><p class="muted"><?= $d['announcement'] !== '' ? e($d['announcement']) : 'No announcements.' ?></p></div></section>

<!-- ================= DESTINATIONS & PACKAGES ================= -->
<section id="pBrowse" class="panel-page<?= panel_class('pBrowse', $tab) ?>"><h2>Destinations &amp; Packages</h2>
<form method="get" action="../controllers/TravelerIndexController.php" class="inline-form" style="margin:14px 0;width:100%">
<input type="hidden" name="tab" value="pBrowse">
<input name="q" placeholder="Search destinations or packages..." value="<?= e($d['q']) ?>" style="width:100%;padding:12px;font-size:14px">
<button type="submit">Search</button></form>
<h3>Destinations</h3><div class="cards-sm">
<?php foreach ($d['destinations'] as $x) { ?>
<div class="card"><img src="<?= e($x['image_url']) ?>" alt="<?= e($x['name']) ?>"><div class="card-body"><h3><?= e($x['name']) ?></h3><p><?= e($x['location']) ?> · <?= e($x['description']) ?></p></div></div>
<?php } if (!$d['destinations']) { echo '<p class="muted">No destinations found.</p>'; } ?>
</div>
<h3 style="margin-top:28px">Tour Packages</h3><div class="cards-sm">
<?php foreach ($d['packages'] as $x) { ?>
<div class="card"><div class="card-body"><h3><?= e($x['title']) ?></h3><p><?= e($x['destination_name']) ?> · <?= (int)$x['days'] ?> days</p><p><?= e($x['inclusions']) ?></p><div class="price"><?= money($x['price']) ?></div></div></div>
<?php } if (!$d['packages']) { echo '<p class="muted">No packages found.</p>'; } ?>
</div></section>

<!-- ================= HOTELS & TRANSPORT (information only) ================= -->
<section id="pStay" class="panel-page<?= panel_class('pStay', $tab) ?>"><h2>Hotels &amp; Transport</h2><p class="muted">Information only — managed by hotel managers and transport providers.</p>
<div class="panel"><h3>Hotels &amp; Rooms</h3><div class="table-wrap"><table><thead><tr><th>Hotel</th><th>Room</th><th>Capacity</th><th>Price / night</th><th>Status</th></tr></thead><tbody>
<?php foreach ($d['rooms'] as $r) { ?>
<tr><td><?= e($r['hotel_name']) ?><br><span class="small"><?= e($r['hotel_address']) ?></span></td><td><?= e($r['room_type']) ?></td><td><?= (int)$r['capacity'] ?></td><td><?= money($r['price']) ?></td><td><?= badge($r['available'] ? 'Available' : 'Unavailable') ?></td></tr>
<?php } if (!$d['rooms']) { echo '<tr><td colspan="5">No rooms listed yet.</td></tr>'; } ?>
</tbody></table></div></div>
<div class="panel"><h3>Transport Routes</h3><div class="table-wrap"><table><thead><tr><th>Route</th><th>Vehicle</th><th>Capacity</th><th>Fare</th><th>Status</th></tr></thead><tbody>
<?php foreach ($d['routes'] as $r) { ?>
<tr><td><?= e($r['origin']) ?> → <?= e($r['destination']) ?></td><td><?= e($r['vehicle_type']) ?></td><td><?= (int)$r['vehicle_capacity'] ?></td><td><?= money($r['fare']) ?></td><td><?= badge($r['vehicle_available'] ? 'Available' : 'Unavailable') ?></td></tr>
<?php } if (!$d['routes']) { echo '<tr><td colspan="5">No routes listed yet.</td></tr>'; } ?>
</tbody></table></div></div></section>

<!-- ================= ITINERARY PLANNER ================= -->
<section id="pPlan" class="panel-page<?= panel_class('pPlan', $tab) ?>"><h2>Itinerary Planner</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 1 · Add itinerary item</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="itin_add">
<div class="row2"><div class="form-group"><label for="itTitle">Destination / activity *</label><input id="itTitle" name="title" placeholder="e.g. Visit Inani Beach"></div>
<div class="form-group"><label for="itDate">Date *</label><input type="date" id="itDate" name="date"></div></div>
<div class="form-group"><label for="itNote">Note</label><input id="itNote" name="note" placeholder="Optional note"></div>
<button type="submit">Add to Itinerary</button></form>
<div class="panel"><h3>My Itinerary</h3><ul class="item-list">
<?php foreach ($d['itinerary'] as $i) { ?>
<li><span><?= e($i['plan_date']) ?> — <?= e($i['title']) ?><?= $i['note'] !== '' ? ' (' . e($i['note']) . ')' : '' ?></span>
<span class="row-actions">
<form method="post" action="<?= e($act) ?>" class="inline-form"><?= csrf_field() ?><input type="hidden" name="action" value="itin_edit"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><input name="title" value="<?= e($i['title']) ?>"><button type="submit" class="mini light">Save title</button></form>
<?php post_button($act, 'itin_delete', $i['id'], 'Remove'); ?>
</span></li>
<?php } if (!$d['itinerary']) { echo '<li><span class="muted">Nothing planned yet.</span></li>'; } ?>
</ul></div></section>

<!-- ================= BUDGET PLANNER ================= -->
<section id="pBudget" class="panel-page<?= panel_class('pBudget', $tab) ?>"><h2>Budget Planner</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 2 · Estimate trip budget</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="budget">
<div class="row2"><div class="form-group"><label for="bgPack">Tour package</label><select id="bgPack" name="package">
<?php foreach ($d['allPackages'] as $p) { ?><option value="<?= (int)$p['id'] ?>"><?= e($p['title']) ?> (<?= money($p['price']) ?>)</option><?php } ?>
</select></div>
<div class="form-group"><label for="bgPeople">Travelers *</label><input type="number" id="bgPeople" name="people" min="1" value="1"></div></div>
<div class="row2"><div class="form-group"><label for="bgNights">Hotel nights</label><input type="number" id="bgNights" name="nights" min="0" value="0"></div>
<div class="form-group"><label for="bgRoom">Room (price / night)</label><select id="bgRoom" name="room"><option value="0">None</option>
<?php foreach ($d['rooms'] as $r) { ?><option value="<?= (int)$r['id'] ?>"><?= e($r['hotel_name']) ?> – <?= e($r['room_type']) ?> (<?= money($r['price']) ?>)</option><?php } ?>
</select></div></div>
<div class="row2"><div class="form-group"><label for="bgRoute">Transport route (fare / person)</label><select id="bgRoute" name="route"><option value="0">None</option>
<?php foreach ($d['routes'] as $r) { ?><option value="<?= (int)$r['id'] ?>"><?= e($r['origin']) ?> → <?= e($r['destination']) ?> (<?= money($r['fare']) ?>)</option><?php } ?>
</select></div>
<div class="form-group"><label for="bgOther">Other costs (৳)</label><input type="number" id="bgOther" name="other" min="0" value="0"></div></div>
<button type="submit">Calculate</button></form>
<div class="panel"><h3>Estimated Total</h3>
<?php if (!empty($_SESSION['budget'])) { $b = $_SESSION['budget']; unset($_SESSION['budget']); ?>
<table><tr><td>Package (<?= (int)$b['people'] ?> × <?= money($b['price']) ?>)</td><td><?= money($b['package']) ?></td></tr>
<tr><td>Accommodation (<?= (int)$b['nights'] ?> nights)</td><td><?= money($b['hotel']) ?></td></tr>
<tr><td>Transport (<?= (int)$b['people'] ?> × fare)</td><td><?= money($b['trans']) ?></td></tr>
<tr><td>Other costs</td><td><?= money($b['other']) ?></td></tr>
<tr><th>Total estimate</th><th><?= money($b['total']) ?></th></tr></table>
<?php } else { ?><div class="muted">Fill the form and press Calculate.</div><?php } ?>
</div></section>

<!-- ================= BOOKING REQUEST ================= -->
<section id="pBook" class="panel-page<?= panel_class('pBook', $tab) ?>"><h2>Booking Request</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 3 · Request a tour booking</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="book">
<div class="form-group"><label for="bkPack">Tour package *</label><select id="bkPack" name="package">
<?php foreach ($d['allPackages'] as $p) { ?><option value="<?= (int)$p['id'] ?>"><?= e($p['title']) ?> (<?= money($p['price']) ?>)</option><?php } ?>
</select></div>
<div class="row2"><div class="form-group"><label for="bkDate">Preferred date *</label><input type="date" id="bkDate" name="date" min="<?= date('Y-m-d') ?>"></div>
<div class="form-group"><label for="bkPeople">Number of travelers *</label><input type="number" id="bkPeople" name="people" min="1" value="1"></div></div>
<div class="form-group"><label for="bkNote">Special request</label><textarea id="bkNote" name="note"></textarea></div>
<button type="submit">Submit Request</button></form></section>

<!-- ================= MY BOOKINGS ================= -->
<section id="pMy" class="panel-page<?= panel_class('pMy', $tab) ?>"><h2>My Bookings</h2><p class="muted">Status is updated by the Administrator.</p>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>ID</th><th>Package</th><th>Date</th><th>People</th><th>Status</th><th>Tour</th><th>Action</th></tr></thead><tbody>
<?php foreach ($d['bookings'] as $b) { ?>
<tr><td><?= e(booking_ref($b['id'])) ?></td><td><?= e($b['package_title']) ?></td><td><?= e($b['travel_date']) ?></td><td><?= (int)$b['people'] ?></td><td><?= badge($b['status']) ?></td><td><?= $b['tour_status'] !== '' ? e($b['tour_status']) : '-' ?></td>
<td><?php if ($b['status'] === 'Pending') { post_button($act, 'booking_cancel', $b['id'], 'Cancel request', 'light', 'Cancel this request?'); } else { echo '-'; } ?></td></tr>
<?php } if (!$d['bookings']) { echo '<tr><td colspan="7">No bookings yet.</td></tr>'; } ?>
</tbody></table></div></div></section>

<!-- ================= REVIEWS ================= -->
<section id="pReview" class="panel-page<?= panel_class('pReview', $tab) ?>"><h2>Reviews &amp; Ratings</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 4 · Review a completed tour</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="review_add">
<div class="form-group"><label for="rvBooking">Completed tour *</label><select id="rvBooking" name="booking">
<?php foreach ($d['reviewable'] as $b) { ?><option value="<?= (int)$b['id'] ?>"><?= e(booking_ref($b['id'])) ?> – <?= e($b['package_title']) ?></option><?php } ?>
<?php if (!$d['reviewable']) { echo '<option value="">No completed tours to review</option>'; } ?>
</select></div>
<div class="form-group"><label for="rvRating">Rating *</label><select id="rvRating" name="rating"><option>5</option><option>4</option><option>3</option><option>2</option><option>1</option></select></div>
<div class="form-group"><label for="rvText">Your review *</label><textarea id="rvText" name="text"></textarea></div>
<button type="submit">Submit Review</button></form>
<div class="panel"><h3>My Reviews</h3><ul class="item-list">
<?php foreach ($d['reviews'] as $r) { ?>
<li><span><?= str_repeat('★', (int)$r['rating']) ?> — <?= e($r['review_text']) ?> <span class="small">(<?= e(booking_ref($r['booking_id'])) ?>)</span></span><?php post_button($act, 'review_delete', $r['id'], 'Delete'); ?></li>
<?php } if (!$d['reviews']) { echo '<li><span class="muted">No reviews yet.</span></li>'; } ?>
</ul></div></section>

<!-- ================= PROFILE ================= -->
<section id="pProfile" class="panel-page<?= panel_class('pProfile', $tab) ?>"><h2>My Profile</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 5 · Update profile</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="profile">
<div class="form-group"><label for="pfName">Full name *</label><input id="pfName" name="name" value="<?= e($d['profile']['name']) ?>"></div>
<div class="form-group"><label for="pfPhone">Phone *</label><input id="pfPhone" name="phone" value="<?= e($d['profile']['phone']) ?>"></div>
<div class="form-group"><label for="pfPass">New password (leave blank to keep)</label><input type="password" id="pfPass" name="password"></div>
<button type="submit">Save Profile</button></form>
<div class="panel"><h3>Account</h3><p class="muted"><?= e($d['profile']['name']) ?> · <?= e($d['profile']['email']) ?> · <?= e($d['profile']['phone']) ?></p></div></section>

</main></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
