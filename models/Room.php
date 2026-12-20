<?php
// TABLE: rooms   (Hotel Manager)

function room_byHotel($hotelId) {
    return db_all("SELECT * FROM rooms WHERE hotel_id = ? ORDER BY id", "i", array($hotelId));
}

// every room of every hotel that has a name (shown to travelers)
function room_allPublic() {
    return db_all("SELECT r.*, h.name AS hotel_name, h.address AS hotel_address
                   FROM rooms r JOIN hotels h ON h.id = r.hotel_id
                   WHERE h.name <> '' ORDER BY h.name, r.id");
}

function room_find($id) {
    return db_one("SELECT * FROM rooms WHERE id = ?", "i", array($id));
}

function room_add($hotelId, $type, $capacity, $price, $available) {
    return db_exec("INSERT INTO rooms (hotel_id, room_type, capacity, price, available) VALUES (?, ?, ?, ?, ?)",
                   "isiii", array($hotelId, $type, $capacity, $price, $available)) !== false;
}

function room_toggle($id, $hotelId) {
    return db_exec("UPDATE rooms SET available = 1 - available WHERE id = ? AND hotel_id = ?",
                   "ii", array($id, $hotelId)) !== false;
}

function room_updatePrice($id, $hotelId, $price) {
    return db_exec("UPDATE rooms SET price = ? WHERE id = ? AND hotel_id = ?",
                   "iii", array($price, $id, $hotelId)) !== false;
}

function room_delete($id, $hotelId) {
    return db_exec("DELETE FROM rooms WHERE id = ? AND hotel_id = ?", "ii", array($id, $hotelId)) !== false;
}

function room_count() {
    return db_count("SELECT COUNT(*) FROM rooms");
}
