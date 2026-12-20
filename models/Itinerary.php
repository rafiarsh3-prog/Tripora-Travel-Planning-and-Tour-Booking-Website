<?php
// TABLE: itineraries   (Traveler)

function itin_byUser($uid) {
    return db_all("SELECT * FROM itineraries WHERE traveler_id = ? ORDER BY plan_date, id", "i", array($uid));
}

function itin_add($uid, $title, $date, $note) {
    return db_exec("INSERT INTO itineraries (traveler_id, title, plan_date, note) VALUES (?, ?, ?, ?)",
                   "isss", array($uid, $title, $date, $note)) !== false;
}

function itin_updateTitle($id, $uid, $title) {
    return db_exec("UPDATE itineraries SET title = ? WHERE id = ? AND traveler_id = ?",
                   "sii", array($title, $id, $uid)) !== false;
}

function itin_delete($id, $uid) {
    return db_exec("DELETE FROM itineraries WHERE id = ? AND traveler_id = ?", "ii", array($id, $uid)) !== false;
}
