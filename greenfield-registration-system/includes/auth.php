<?php
// includes/auth.php — Session helpers

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function require_login() {
    if (!is_logged_in()) {
        header("Location: /greenfield-registration-system/login.php");
        exit();
    }
}

function require_student() {
    require_login();
    if ($_SESSION['role'] !== 'student') {
        header("Location: /greenfield-registration-system/login.php");
        exit();
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['role'] !== 'admin') {
        header("Location: /greenfield-registration-system/login.php");
        exit();
    }
}

function redirect_if_logged_in() {
    if (is_logged_in()) {
        if ($_SESSION['role'] === 'admin') {
            header("Location: /greenfield-registration-system/admin/dashboard.php");
        } else {
            header("Location: /greenfield-registration-system/student/dashboard.php");
        }
        exit();
    }
}

// Returns initials from a full name e.g. "Alice Mwangi" → "AM"
function get_initials($name) {
    $parts = explode(' ', trim($name));
    $initials = '';
    foreach ($parts as $p) {
        if (!empty($p)) $initials .= strtoupper($p[0]);
    }
    return substr($initials, 0, 2);
}

// Fetch registration settings row (always row id=1)
function get_reg_settings($conn) {
    $res = $conn->query("SELECT * FROM registration_settings WHERE id = 1 LIMIT 1");
    if ($res && $res->num_rows > 0) {
        return $res->fetch_assoc();
    }
    // Safe default if table is empty
    return [
        'is_open'       => 0,
        'open_date'     => null,
        'close_date'    => null,
        'max_units'     => 8,
        'academic_year' => '2024/2025',
    ];
}