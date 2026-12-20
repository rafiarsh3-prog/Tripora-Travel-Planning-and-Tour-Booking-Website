<?php
require_once __DIR__ . '/../includes/functions.php';
$home = isset($_SESSION['home']) ? $_SESSION['home'] : array('announcement' => '');
$pageTitle = 'Home';
include __DIR__ . '/../includes/header.php';
?>
<?php if ($home['announcement'] !== '') { ?>
<div class="notice" style="text-align:center;margin:0"><?= e($home['announcement']) ?></div>
<?php } ?>
<section class="hero"><div>
<h1>Explore the world with Tripora</h1>
<p>One portal for travelers, administrators, tour guides, hotel managers and transport providers. Log in to plan trips, manage tours and keep travel information in one place.</p>
<a class="btn light" href="login.php">Login to Portal</a> <a class="btn" href="register.php">Traveler Sign Up</a>
</div></section>
<section class="section" id="about"><div class="container section-title">
<h2>About Tripora</h2>
<p class="muted">Tripora is a travel planning and tour booking portal. Travelers explore destinations and packages, build itineraries, estimate budgets and send tour booking requests. Administrators, guides, hotel managers and transport providers each get their own workspace to keep the information up to date.</p>
</div></section>
<section class="section gray" id="how"><div class="container">
<div class="section-title"><h2>How it works</h2></div>
<div class="grid how">
<div class="card"><div class="card-body"><h3>Log in</h3><p>Choose your role on the login page and sign in with your account.</p></div></div>
<div class="card"><div class="card-body"><h3>Open your portal</h3><p>You are taken to a workspace made only for your role.</p></div></div>
<div class="card"><div class="card-body"><h3>Work &amp; stay in sync</h3><p>Bookings, guide assignments, hotels and transport data are shared across all portals.</p></div></div>
</div></div></section>
<section class="section" id="portals"><div class="container">
<div class="section-title"><h2>Five portals, one system</h2></div>
<div class="grid">
<div class="card"><div class="card-body"><h3>Traveler</h3><p>Destinations, packages, itinerary, budget, bookings and reviews.</p></div></div>
<div class="card"><div class="card-body"><h3>Administrator</h3><p>Users, destinations, packages, bookings, guide assignment, site content.</p></div></div>
<div class="card"><div class="card-body"><h3>Tour Guide</h3><p>Assigned tours, schedules, tour status and notes.</p></div></div>
<div class="card"><div class="card-body"><h3>Hotel Manager</h3><p>Hotel profile, room details, prices and availability.</p></div></div>
<div class="card"><div class="card-body"><h3>Transport Provider</h3><p>Vehicles, routes, fares and availability.</p></div></div>
</div>
<div class="section-title" style="margin-top:32px"><a class="btn" href="login.php">Go to Login</a></div>
</div></section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
