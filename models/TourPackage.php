<?php
// TABLE: packages   (Administrator)

function pkg_all() {
    return db_all("SELECT p.*, d.name AS destination_name
                   FROM packages p JOIN destinations d ON d.id = p.destination_id
                   ORDER BY p.id");
}

function pkg_find($id) {
    return db_one("SELECT p.*, d.name AS destination_name
                   FROM packages p JOIN destinations d ON d.id = p.destination_id
                   WHERE p.id = ?", "i", array($id));
}

function pkg_search($q) {
    if ($q === '') {
        return pkg_all();
    }
    $like = '%' . $q . '%';
    return db_all("SELECT p.*, d.name AS destination_name
                   FROM packages p JOIN destinations d ON d.id = p.destination_id
                   WHERE p.title LIKE ? OR d.name LIKE ?
                   ORDER BY p.id", "ss", array($like, $like));
}

function pkg_add($title, $destId, $days, $price, $inclusions) {
    return db_exec("INSERT INTO packages (title, destination_id, days, price, inclusions) VALUES (?, ?, ?, ?, ?)",
                   "siiis", array($title, $destId, $days, $price, $inclusions)) !== false;
}

function pkg_updatePrice($id, $price) {
    return db_exec("UPDATE packages SET price = ? WHERE id = ?", "ii", array($price, $id)) !== false;
}

function pkg_delete($id) {
    return db_exec("DELETE FROM packages WHERE id = ?", "i", array($id)) !== false;
}

function pkg_bookingCount($id) {
    return db_count("SELECT COUNT(*) FROM bookings WHERE package_id = ?", "i", array($id));
}
