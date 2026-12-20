<?php
// TABLE: tour_notes   (Tour Guide)

function note_byGuide($guideId) {
    return db_all("SELECT * FROM tour_notes WHERE guide_id = ? ORDER BY id DESC", "i", array($guideId));
}

function note_add($bookingId, $guideId, $text) {
    return db_exec("INSERT INTO tour_notes (booking_id, guide_id, note) VALUES (?, ?, ?)",
                   "iis", array($bookingId, $guideId, $text)) !== false;
}

function note_delete($id, $guideId) {
    return db_exec("DELETE FROM tour_notes WHERE id = ? AND guide_id = ?", "ii", array($id, $guideId)) !== false;
}
