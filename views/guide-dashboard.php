<?php
require_once __DIR__ . '/../includes/functions.php';
require_role('Tour Guide');
if (empty($_SESSION['view']) || $_SESSION['view']['role'] !== 'Tour Guide') {
    header('Location: ../controllers/GuideIndexController.php');
    exit();
}
$d    = $_SESSION['view'];
$act  = '../controllers/GuideController.php';
$menu = array('gTours' => 'Assigned Tours', 'gStatus' => 'Update Tour Status', 'gNotes' => 'Tour Notes',
              'gAvail' => 'My Availability', 'gProf' => 'My Profile');
$tab = active_tab(array_keys($menu));

// counts for the overview cards
$cAss = 0; $cOn = 0; $cDone = 0;
foreach ($d['tours'] as $t) {
    if ($t['tour_status'] === 'Assigned')  { $cAss++; }
    if ($t['tour_status'] === 'Ongoing')   { $cOn++; }
    if ($t['tour_status'] === 'Completed') { $cDone++; }
}

$pageTitle = 'Tour Guide Portal';
$roleTag   = 'Tour Guide';
include __DIR__ . '/../includes/portal_top.php';
?>
<div class="portal"><aside class="sidebar">
<?php sidebar_buttons($menu, $tab); ?>
</aside><main class="main">

<!-- ================= ASSIGNED TOURS ================= -->
<section id="gTours" class="panel-page<?= panel_class('gTours', $tab) ?>"><h2>Assigned Tours</h2><p class="muted">Tours assigned to you by the Administrator.</p>
<div class="stats"><div class="stat"><span class="muted">Assigned</span><strong><?= $cAss ?></strong></div><div class="stat"><span class="muted">Ongoing</span><strong><?= $cOn ?></strong></div><div class="stat"><span class="muted">Completed</span><strong><?= $cDone ?></strong></div></div>
<div class="panel"><div class="table-wrap"><table><thead><tr><th>ID</th><th>Package</th><th>Date</th><th>People</th><th>Status</th><th>Details</th></tr></thead><tbody>
<?php foreach ($d['tours'] as $t) { ?>
<tr><td><?= e(booking_ref($t['id'])) ?></td><td><?= e($t['package_title']) ?></td><td><?= e($t['travel_date']) ?></td><td><?= (int)$t['people'] ?></td><td><?= $t['tour_status'] !== '' ? badge($t['tour_status']) : '-' ?></td>
<td><a class="btn light mini" href="../controllers/GuideIndexController.php?tab=gTours&amp;tour=<?= (int)$t['id'] ?>">View</a></td></tr>
<?php } if (!$d['tours']) { echo '<tr><td colspan="6">No tours assigned yet.</td></tr>'; } ?>
</tbody></table></div></div>
<div class="panel"><h3>Tour details</h3>
<?php if ($d['detail']) { $t = $d['detail']; ?>
<div class="muted"><strong><?= e($t['package_title']) ?></strong><br>
Destination: <?= e($t['destination_name']) ?> (<?= e($t['destination_location']) ?>)<br>
Date: <?= e($t['travel_date']) ?> · Travelers: <?= (int)$t['people'] ?> · Days: <?= (int)$t['package_days'] ?><br>
Traveler: <?= e($t['traveler_name']) ?><br>
Inclusions: <?= e($t['package_inclusions']) ?><br>
Special request: <?= $t['note'] !== '' ? e($t['note']) : 'None' ?></div>
<?php } else { ?><div class="muted">Select a tour to view details.</div><?php } ?>
</div></section>

<!-- ================= UPDATE TOUR STATUS ================= -->
<section id="gStatus" class="panel-page<?= panel_class('gStatus', $tab) ?>"><h2>Update Tour Status</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 1 · Tour progress</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="status">
<div class="form-group"><label for="stTour">Tour *</label><select id="stTour" name="tour">
<?php foreach ($d['tours'] as $t) { ?><option value="<?= (int)$t['id'] ?>"><?= e(booking_ref($t['id'])) ?> – <?= e($t['package_title']) ?></option><?php } ?>
<?php if (!$d['tours']) { echo '<option value="">No tours</option>'; } ?>
</select></div>
<div class="form-group"><label for="stVal">New status *</label><select id="stVal" name="status"><option>Ongoing</option><option>Completed</option></select></div>
<button type="submit">Update Status</button></form></section>

<!-- ================= TOUR NOTES ================= -->
<section id="gNotes" class="panel-page<?= panel_class('gNotes', $tab) ?>"><h2>Tour Notes</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 2 · Add tour note</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="note_add">
<div class="form-group"><label for="ntTour">Tour *</label><select id="ntTour" name="tour">
<?php foreach ($d['tours'] as $t) { ?><option value="<?= (int)$t['id'] ?>"><?= e(booking_ref($t['id'])) ?> – <?= e($t['package_title']) ?></option><?php } ?>
<?php if (!$d['tours']) { echo '<option value="">No tours</option>'; } ?>
</select></div>
<div class="form-group"><label for="ntText">Note *</label><textarea id="ntText" name="note"></textarea></div>
<button type="submit">Add Note</button></form>
<div class="panel"><h3>Notes</h3><ul class="item-list">
<?php foreach ($d['notes'] as $n) { ?>
<li><span><?= e(booking_ref($n['booking_id'])) ?>: <?= e($n['note']) ?></span><?php post_button($act, 'note_delete', $n['id'], 'Delete'); ?></li>
<?php } if (!$d['notes']) { echo '<li><span class="muted">No notes yet.</span></li>'; } ?>
</ul></div></section>

<!-- ================= AVAILABILITY ================= -->
<section id="gAvail" class="panel-page<?= panel_class('gAvail', $tab) ?>"><h2>My Availability</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 3 · Add available date</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="avail_add">
<div class="form-group"><label for="avDate">Date *</label><input type="date" id="avDate" name="date" min="<?= date('Y-m-d') ?>"></div>
<button type="submit">Add Date</button></form>
<div class="panel"><h3>Available dates</h3><ul class="item-list">
<?php foreach ($d['avail'] as $a) { ?>
<li><span><?= e($a['avail_date']) ?></span><?php post_button($act, 'avail_delete', $a['id'], 'Remove'); ?></li>
<?php } if (!$d['avail']) { echo '<li><span class="muted">No dates added.</span></li>'; } ?>
</ul></div></section>

<!-- ================= PROFILE ================= -->
<section id="gProf" class="panel-page<?= panel_class('gProf', $tab) ?>"><h2>My Profile</h2>
<form method="post" action="<?= e($act) ?>" class="form-box" novalidate><h3>FORM 4 · Update profile</h3>
<?= csrf_field() ?><input type="hidden" name="action" value="profile">
<div class="form-group"><label for="pfName">Full name *</label><input id="pfName" name="name" value="<?= e($d['profile']['name']) ?>"></div>
<div class="form-group"><label for="pfPhone">Phone *</label><input id="pfPhone" name="phone" value="<?= e($d['profile']['phone']) ?>"></div>
<div class="form-group"><label for="pfPass">New password (leave blank to keep)</label><input type="password" id="pfPass" name="password"></div>
<button type="submit">Save Profile</button></form>
<div class="panel"><p class="muted"><?= e($d['profile']['name']) ?> · <?= e($d['profile']['email']) ?> · <?= e($d['profile']['phone']) ?></p></div></section>

</main></div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
