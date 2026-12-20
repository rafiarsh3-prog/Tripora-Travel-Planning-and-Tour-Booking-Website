<?php
// TABLE: hotels   (Hotel Manager) - one hotel per manager

// gets the manager's hotel; creates an empty one the first time
function hotel_forOwner($uid) {
    $h = db_one("SELECT * FROM hotels WHERE owner_id = ?", "i", array($uid));
    if (!$h) {
        db_exec("INSERT INTO hotels (owner_id) VALUES (?)", "i", array($uid));
        $h = db_one("SELECT * FROM hotels WHERE owner_id = ?", "i", array($uid));
    }
    return $h;
}

function hotel_save($uid, $name, $phone, $address, $desc) {
    return db_exec("UPDATE hotels SET name = ?, phone = ?, address = ?, description = ? WHERE owner_id = ?",
                   "ssssi", array($name, $phone, $address, $desc, $uid)) !== false;
}

function hotel_countNamed() {
    return db_count("SELECT COUNT(*) FROM hotels WHERE name <> ''");
}
