<?php
// TABLE: vehicles   (Transport Provider)

function veh_byOwner($uid) {
    return db_all("SELECT * FROM vehicles WHERE owner_id = ? ORDER BY id", "i", array($uid));
}

function veh_find($id, $uid) {
    return db_one("SELECT * FROM vehicles WHERE id = ? AND owner_id = ?", "ii", array($id, $uid));
}

function veh_add($uid, $type, $capacity, $plate, $available) {
    return db_exec("INSERT INTO vehicles (owner_id, type, capacity, plate, available) VALUES (?, ?, ?, ?, ?)",
                   "isisi", array($uid, $type, $capacity, $plate, $available)) !== false;
}

function veh_toggle($id, $uid) {
    return db_exec("UPDATE vehicles SET available = 1 - available WHERE id = ? AND owner_id = ?",
                   "ii", array($id, $uid)) !== false;
}

// routes that use the vehicle are removed too (ON DELETE CASCADE)
function veh_delete($id, $uid) {
    return db_exec("DELETE FROM vehicles WHERE id = ? AND owner_id = ?", "ii", array($id, $uid)) !== false;
}

function veh_routeCount($id) {
    return db_count("SELECT COUNT(*) FROM routes WHERE vehicle_id = ?", "i", array($id));
}

function veh_count() {
    return db_count("SELECT COUNT(*) FROM vehicles");
}

function veh_ownerCount() {
    return db_count("SELECT COUNT(DISTINCT owner_id) FROM vehicles");
}
