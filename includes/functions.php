<?php
// ---------------------------------------------------------------
//  Shared helper functions  (loaded with require_once everywhere)
// ---------------------------------------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* ---------- output helpers ---------- */
function e($value) {                      // escape text before printing in HTML
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function money($n) {
    return '৳ ' . number_format((float)$n);
}
function badge($text) {
    return '<span class="badge ' . e($text) . '">' . e($text) . '</span>';
}

/* ---------- input helpers ---------- */
function clean($v) {
    return trim((string)$v);
}
function post($key) {                     // trimmed value from a POST form
    return isset($_POST[$key]) ? clean($_POST[$key]) : '';
}
function query($key) {                    // trimmed value from the URL (?key=value)
    return isset($_GET[$key]) ? clean($_GET[$key]) : '';
}

/* ---------- validation helpers ---------- */
function is_email($v)     { return filter_var($v, FILTER_VALIDATE_EMAIL) !== false; }
function normalize_phone($v) { return preg_replace('/[\s-]/', '', (string)$v); }
function is_phone($v)     { return preg_match('/^\+?[0-9]{7,15}$/', normalize_phone($v)) === 1; }
function is_pos_int($v)   { return ctype_digit((string)$v) && (int)$v > 0; }
function is_nonneg_int($v){ return ctype_digit((string)$v); }
function is_date($v) {
    $d = DateTime::createFromFormat('Y-m-d', (string)$v);
    return $d !== false && $d->format('Y-m-d') === $v;
}
function is_future_date($v) {             // today or later
    return is_date($v) && $v >= date('Y-m-d');
}
function is_url($v) {
    return filter_var($v, FILTER_VALIDATE_URL) !== false && preg_match('/^https?:\/\//i', $v) === 1;
}

/* ---------- roles ---------- */
function all_roles() {
    return array('Traveler', 'Administrator', 'Tour Guide', 'Hotel Manager', 'Transport Provider');
}
function role_controller($role) {         // which controller opens that role's portal
    $map = array(
        'Traveler'           => 'TravelerIndexController.php',
        'Administrator'      => 'AdminIndexController.php',
        'Tour Guide'         => 'GuideIndexController.php',
        'Hotel Manager'      => 'HotelIndexController.php',
        'Transport Provider' => 'TransportIndexController.php'
    );
    return isset($map[$role]) ? $map[$role] : 'LoginIndexController.php';
}

/* ---------- session: login state ---------- */
function current_user() {
    return isset($_SESSION['user']) ? $_SESSION['user'] : null;
}
// every portal controller + view calls this: blocks anyone not logged in as $role
function require_role($role) {
    $u = current_user();
    if (!$u || $u['role'] !== $role) {
        flash('err', 'Please login with the correct account to open that page.');
        header('Location: ../views/login.php');
        exit();
    }
}

/* ---------- session: one-time messages ---------- */
function flash($type, $msg) {             // $type = 'ok' or 'err'
    $_SESSION['flash'] = array('type' => $type, 'msg' => $msg);
}
function show_flash() {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="flash ' . e($f['type']) . '">' . e($f['msg']) . '</div>';
    }
}
// remembers what the user typed in a form that failed validation
function old($key) {
    return isset($_SESSION['old'][$key]) ? e($_SESSION['old'][$key]) : '';
}

/* ---------- session: form security token ---------- */
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}
function csrf_ok() {
    return isset($_POST['csrf'], $_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']);
}

/* ---------- cookies: "remember my email" on the login page ---------- */
function remember_login($email, $role, $remember) {
    $expire = time() + (60 * 60 * 24 * 30);          // 30 days
    if ($remember) {
        setcookie('tripora_email', $email, $expire, '/');
        setcookie('tripora_role',  $role,  $expire, '/');
    } else {
        setcookie('tripora_email', '', time() - 3600, '/');
        setcookie('tripora_role',  '', time() - 3600, '/');
    }
}

/* ---------- portal helpers (controllers) ---------- */
// message + go back to the portal (which reloads fresh data from MySQL)
function finish($role, $tab, $type, $msg) {
    flash($type, $msg);
    if ($tab !== null) {
        $_SESSION['tab'] = $tab;                      // which sidebar panel to show
    }
    header('Location: ' . role_controller($role));
    exit();
}
// first lines of every action controller
function guard_post($role) {
    require_role($role);
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        finish($role, null, 'err', 'Invalid request.');
    }
    if (!csrf_ok()) {
        finish($role, null, 'err', 'Security check failed. Please try again.');
    }
}
// index controllers: remember the panel asked for in ?tab=
function set_tab() {
    if (isset($_GET['tab']) && preg_match('/^[A-Za-z]{2,12}$/', $_GET['tab'])) {
        $_SESSION['tab'] = $_GET['tab'];
    }
}

/* ---------- portal helpers (views) ---------- */
function active_tab($ids) {
    $t = isset($_SESSION['tab']) ? $_SESSION['tab'] : '';
    return in_array($t, $ids, true) ? $t : $ids[0];
}
function panel_class($id, $active) {
    return $id === $active ? ' active' : '';
}
function sidebar_buttons($menu, $active) {       // $menu = array('panelId' => 'Label')
    foreach ($menu as $id => $label) {
        $cls = ($id === $active) ? 'active' : '';
        echo '<button type="button" class="' . $cls . '" data-panel="' . e($id) . '">' . e($label) . '</button>';
    }
}
function booking_ref($id) {                       // 12 -> TRP-012
    return 'TRP-' . str_pad((string)$id, 3, '0', STR_PAD_LEFT);
}

// one small POST button (Remove / Delete / Cancel ...) used inside the portal tables
function post_button($act, $action, $id, $label, $cls = '', $confirm = '', $extra = '') {
    echo '<form method="post" action="' . e($act) . '" class="inline-form"' .
         ($confirm !== '' ? ' onsubmit="return confirm(\'' . e($confirm) . '\')"' : '') . '>' .
         csrf_field() .
         '<input type="hidden" name="action" value="' . e($action) . '">' .
         '<input type="hidden" name="id" value="' . e($id) . '">' . $extra .
         '<button type="submit" class="mini ' . e($cls) . '">' . e($label) . '</button></form>';
}
