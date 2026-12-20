<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../models/Announcement.php';

// load what the home page needs, then show the view
$_SESSION['home'] = array(
    'announcement' => ann_latest()
);

header("Location: ../views/home.php");
exit();
?>
