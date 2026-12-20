<?php
// TABLE: destinations   (Administrator)

function dest_all() {
    return db_all("SELECT * FROM destinations ORDER BY id");
}

function dest_find($id) {
    return db_one("SELECT * FROM destinations WHERE id = ?", "i", array($id));
}

function dest_search($q) {
    if ($q === '') {
        return dest_all();
    }
    $like = '%' . $q . '%';
    return db_all("SELECT * FROM destinations WHERE name LIKE ? OR location LIKE ? ORDER BY id",
                  "ss", array($like, $like));
}

function dest_add($name, $location, $desc, $img) {
    return db_exec("INSERT INTO destinations (name, location, description, image_url) VALUES (?, ?, ?, ?)",
                   "ssss", array($name, $location, $desc, $img)) !== false;
}

function dest_delete($id) {
    return db_exec("DELETE FROM destinations WHERE id = ?", "i", array($id)) !== false;
}

function dest_packageCount($id) {
    return db_count("SELECT COUNT(*) FROM packages WHERE destination_id = ?", "i", array($id));
}
