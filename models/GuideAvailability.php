<?php
// TABLE: guide_availability   (Tour Guide)

function av_byGuide($guideId) {
    return db_all("SELECT * FROM guide_availability WHERE guide_id = ? ORDER BY avail_date", "i", array($guideId));
}

// returns false when the same date was already added (UNIQUE key)
function av_add($guideId, $date) {
    return db_exec("INSERT INTO guide_availability (guide_id, avail_date) VALUES (?, ?)",
                   "is", array($guideId, $date)) !== false;
}

function av_delete($id, $guideId) {
    return db_exec("DELETE FROM guide_availability WHERE id = ? AND guide_id = ?", "ii", array($id, $guideId)) !== false;
}
