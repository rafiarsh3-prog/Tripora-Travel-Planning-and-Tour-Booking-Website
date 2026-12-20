<?php
// TABLE: announcements   (Administrator)

function ann_all() {
    return db_all("SELECT * FROM announcements ORDER BY id DESC");
}

function ann_latest() {
    $r = db_one("SELECT message FROM announcements ORDER BY id DESC LIMIT 1");
    return $r ? $r['message'] : '';
}

function ann_add($message) {
    return db_exec("INSERT INTO announcements (message) VALUES (?)", "s", array($message)) !== false;
}

function ann_delete($id) {
    return db_exec("DELETE FROM announcements WHERE id = ?", "i", array($id)) !== false;
}
