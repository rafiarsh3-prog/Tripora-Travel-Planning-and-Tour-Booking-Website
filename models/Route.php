<?php
// TABLE: routes   (Transport Provider)

function route_byOwner($uid) {
    return db_all("SELECT r.*, v.type AS vehicle_type, v.plate AS vehicle_plate
                   FROM routes r JOIN vehicles v ON v.id = r.vehicle_id
                   WHERE r.owner_id = ? ORDER BY r.id", "i", array($uid));
}

// every route of every provider (shown to travelers)
function route_allPublic() {
    return db_all("SELECT r.*, v.type AS vehicle_type, v.capacity AS vehicle_capacity,
                          v.available AS vehicle_available
                   FROM routes r JOIN vehicles v ON v.id = r.vehicle_id ORDER BY r.id");
}

function route_find($id) {
    return db_one("SELECT * FROM routes WHERE id = ?", "i", array($id));
}

function route_add($uid, $from, $to, $fare, $vehicleId) {
    return db_exec("INSERT INTO routes (owner_id, origin, destination, fare, vehicle_id) VALUES (?, ?, ?, ?, ?)",
                   "issii", array($uid, $from, $to, $fare, $vehicleId)) !== false;
}

function route_updateFare($id, $uid, $fare) {
    return db_exec("UPDATE routes SET fare = ? WHERE id = ? AND owner_id = ?", "iii", array($fare, $id, $uid)) !== false;
}

function route_delete($id, $uid) {
    return db_exec("DELETE FROM routes WHERE id = ? AND owner_id = ?", "ii", array($id, $uid)) !== false;
}
