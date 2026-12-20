<?php
// TABLE: reviews   (Traveler)

function rev_byUser($uid) {
    return db_all("SELECT * FROM reviews WHERE traveler_id = ? ORDER BY id DESC", "i", array($uid));
}

function rev_add($uid, $bookingId, $rating, $text) {
    return db_exec("INSERT INTO reviews (traveler_id, booking_id, rating, review_text) VALUES (?, ?, ?, ?)",
                   "iiis", array($uid, $bookingId, $rating, $text)) !== false;
}

function rev_delete($id, $uid) {
    return db_exec("DELETE FROM reviews WHERE id = ? AND traveler_id = ?", "ii", array($id, $uid)) !== false;
}
