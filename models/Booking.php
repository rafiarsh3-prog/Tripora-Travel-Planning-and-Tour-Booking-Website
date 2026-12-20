<?php
// TABLE: bookings   (Traveler creates them, Administrator confirms, Guide runs them)

function booking_select() {                  // common SELECT used by many functions
    return "SELECT b.*, t.name AS traveler_name, p.title AS package_title, p.days AS package_days,
                   p.inclusions AS package_inclusions, d.name AS destination_name,
                   d.location AS destination_location, g.name AS guide_name
            FROM bookings b
            JOIN users t ON t.id = b.traveler_id
            JOIN packages p ON p.id = b.package_id
            JOIN destinations d ON d.id = p.destination_id
            LEFT JOIN users g ON g.id = b.guide_id ";
}

function booking_all() {
    return db_all(booking_select() . "ORDER BY b.id DESC");
}

function booking_find($id) {
    return db_one(booking_select() . "WHERE b.id = ?", "i", array($id));
}

function booking_byTraveler($uid) {
    return db_all(booking_select() . "WHERE b.traveler_id = ? ORDER BY b.id DESC", "i", array($uid));
}

function booking_create($uid, $packageId, $date, $people, $note) {
    return db_exec("INSERT INTO bookings (traveler_id, package_id, travel_date, people, note, status)
                    VALUES (?, ?, ?, ?, ?, 'Pending')",
                   "iisis", array($uid, $packageId, $date, $people, $note)) !== false;
}

// admin: Confirmed or Cancelled
function booking_setStatus($id, $status) {
    if ($status === 'Cancelled') {
        return db_exec("UPDATE bookings SET status = 'Cancelled', guide_id = NULL, tour_status = '' WHERE id = ?",
                       "i", array($id)) !== false;
    }
    return db_exec("UPDATE bookings SET status = ? WHERE id = ?", "si", array($status, $id)) !== false;
}

// traveler: cancel own request (only while Pending). Returns affected rows.
function booking_cancelByTraveler($id, $uid) {
    return db_exec("UPDATE bookings SET status = 'Cancelled' WHERE id = ? AND traveler_id = ? AND status = 'Pending'",
                   "ii", array($id, $uid));
}

// confirmed tours that still need / can change a guide
function booking_assignable() {
    return db_all("SELECT b.id, t.name AS traveler_name
                   FROM bookings b JOIN users t ON t.id = b.traveler_id
                   WHERE b.status = 'Confirmed' AND b.tour_status <> 'Completed'
                   ORDER BY b.id");
}

function booking_assignGuide($id, $guideId) {
    return db_exec("UPDATE bookings SET guide_id = ?, tour_status = 'Assigned' WHERE id = ?",
                   "ii", array($guideId, $id)) !== false;
}

// guide: tours assigned to this guide
function booking_byGuide($guideId) {
    return db_all(booking_select() . "WHERE b.guide_id = ? AND b.status = 'Confirmed' ORDER BY b.travel_date",
                  "i", array($guideId));
}

function booking_setTourStatus($id, $guideId, $status) {
    return db_exec("UPDATE bookings SET tour_status = ? WHERE id = ? AND guide_id = ? AND status = 'Confirmed'",
                   "sii", array($status, $id, $guideId)) !== false;
}

// traveler: completed tours that have no review yet
function booking_reviewable($uid) {
    return db_all(booking_select() . "WHERE b.traveler_id = ? AND b.tour_status = 'Completed'
                                      AND b.id NOT IN (SELECT booking_id FROM reviews) ORDER BY b.id",
                  "i", array($uid));
}

function booking_count() {
    return db_count("SELECT COUNT(*) FROM bookings");
}

function booking_countPending() {
    return db_count("SELECT COUNT(*) FROM bookings WHERE status = 'Pending'");
}
