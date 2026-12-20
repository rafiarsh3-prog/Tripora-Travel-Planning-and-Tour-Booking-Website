<?php
// TABLE: users   (Administrator owns this table)
// Passwords are stored with password_hash() and checked with password_verify().

function user_findByEmail($email) {
    return db_one("SELECT * FROM users WHERE email = ?", "s", array($email));
}

function user_findById($id) {
    return db_one("SELECT id, name, email, phone, role, active FROM users WHERE id = ?", "i", array($id));
}

// returns the user row when email + password + role match, otherwise null
function user_login($email, $password, $role) {
    $u = db_one("SELECT * FROM users WHERE email = ? AND role = ?", "ss", array($email, $role));
    if ($u && password_verify($password, $u['password'])) {
        return $u;
    }
    return null;
}

function user_create($name, $email, $phone, $password, $role) {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    return db_exec(
        "INSERT INTO users (name, email, phone, password, role, active) VALUES (?, ?, ?, ?, ?, 1)",
        "sssss", array($name, $email, $phone, $hash, $role)
    ) !== false;
}

function user_all() {
    return db_all("SELECT id, name, email, phone, role, active FROM users ORDER BY id");
}

function user_byRole($role, $onlyActive = false) {
    $sql = "SELECT id, name, email, phone, role, active FROM users WHERE role = ?";
    if ($onlyActive) {
        $sql .= " AND active = 1";
    }
    return db_all($sql . " ORDER BY name", "s", array($role));
}

function user_setActive($id, $active) {
    return db_exec("UPDATE users SET active = ? WHERE id = ?", "ii", array($active, $id)) !== false;
}

function user_delete($id) {
    // tours of a removed guide go back to "not assigned"
    db_exec("UPDATE bookings SET tour_status = '' WHERE guide_id = ? AND tour_status <> 'Completed'", "i", array($id));
    return db_exec("DELETE FROM users WHERE id = ?", "i", array($id)) !== false;
}

function user_updateProfile($id, $name, $phone, $newPassword) {
    if ($newPassword !== '') {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        return db_exec("UPDATE users SET name = ?, phone = ?, password = ? WHERE id = ?",
                       "sssi", array($name, $phone, $hash, $id)) !== false;
    }
    return db_exec("UPDATE users SET name = ?, phone = ? WHERE id = ?",
                   "ssi", array($name, $phone, $id)) !== false;
}

function user_count() {
    return db_count("SELECT COUNT(*) FROM users");
}
