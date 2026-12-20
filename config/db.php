<?php
// ---------------------------------------------------------------
//  Database connection (mysqli, same style as W3Schools)
//  XAMPP default login: user "root" with an empty password.
// ---------------------------------------------------------------
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname     = "tripora_db";

mysqli_report(MYSQLI_REPORT_OFF);   // we check results ourselves

$conn = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error() .
        "<br>Did you start MySQL in XAMPP and import database/tripora.sql ?");
}
mysqli_set_charset($conn, "utf8mb4");

// ---------------------------------------------------------------
//  Small helper functions used by every model file.
//  They all use prepared statements (safe from SQL injection).
//  $types : "s" = string, "i" = integer   e.g. "si"
// ---------------------------------------------------------------
function db_run($sql, $types = "", $params = array()) {
    global $conn;
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        return false;
    }
    if ($types !== "") {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return false;
    }
    return $stmt;
}

// SELECT many rows  -> array of rows
function db_all($sql, $types = "", $params = array()) {
    $stmt = db_run($sql, $types, $params);
    if (!$stmt) {
        return array();
    }
    $result = mysqli_stmt_get_result($stmt);
    $rows = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : array();
    mysqli_stmt_close($stmt);
    return $rows;
}

// SELECT one row -> row or null
function db_one($sql, $types = "", $params = array()) {
    $rows = db_all($sql, $types, $params);
    return count($rows) > 0 ? $rows[0] : null;
}

// SELECT COUNT(*) ... -> number
function db_count($sql, $types = "", $params = array()) {
    $row = db_one($sql, $types, $params);
    if (!$row) {
        return 0;
    }
    $values = array_values($row);
    return (int)$values[0];
}

// INSERT / UPDATE / DELETE -> number of affected rows, or false on error
function db_exec($sql, $types = "", $params = array()) {
    $stmt = db_run($sql, $types, $params);
    if (!$stmt) {
        return false;
    }
    $affected = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    return $affected;
}
