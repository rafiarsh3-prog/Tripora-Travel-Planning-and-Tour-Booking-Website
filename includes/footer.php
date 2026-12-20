<?php
// Segment-wise footer: About | Quick links | Contact | Developed by
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/SiteInfo.php';
include __DIR__ . '/team.php';
$siteInfo = site_get();
?>
<footer class="footer">
<div class="footer-cols">
  <div class="footer-seg">
    <h2>TRIPORA</h2>
    <p>Plan your journey. Explore the world.</p>
  </div>
  <div class="footer-seg">
    <h4>Quick Links</h4>
    <p><a href="../index.php">Home</a></p>
    <p><a href="../views/login.php">Login</a></p>
    <p><a href="../views/register.php">Traveler Sign Up</a></p>
  </div>
  <div class="footer-seg">
    <h4>Contact</h4>
    <p><?= e($siteInfo['contact_email']) ?></p>
    <p><?= e($siteInfo['contact_phone']) ?></p>
  </div>
  <div class="footer-seg">
    <h4>Developed By</h4>
    <?php foreach ($team as $member) { ?>
    <p><strong><?= e($member['name']) ?></strong><br><?= e($member['id']) ?></p>
    <?php } ?>
  </div>
</div>
<p class="footer-copy">© 2026 Tripora. All rights reserved.</p>
</footer>
<script src="../js/portal.js"></script>
</body>
</html>
