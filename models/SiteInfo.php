<?php
// TABLE: site_info   (Administrator) - one row with the public contact details

function site_get() {
    $r = db_one("SELECT contact_email, contact_phone FROM site_info WHERE id = 1");
    if ($r) {
        return $r;
    }
    return array('contact_email' => 'info@tripora.com', 'contact_phone' => '+880 1700-000000');
}

function site_save($email, $phone) {
    return db_exec("UPDATE site_info SET contact_email = ?, contact_phone = ? WHERE id = 1",
                   "ss", array($email, $phone)) !== false;
}
