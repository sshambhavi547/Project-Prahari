<?php
/**
 * PRAHARI - Core Configuration
 * UPPWD (Uttar Pradesh Public Works Department)
 *
 * Replace the DEMO auth block with a real PDO/MySQLi connection
 * before production deployment. Structure kept simple so it can be
 * swapped without touching page logic.
 */

session_start();

define('SITE_NAME', 'Prahari');
define('DEPT_NAME_EN', 'Public Works Department');
define('DEPT_NAME_HI', 'लोक निर्माण विभाग');
define('GOVT_NAME_EN', 'Government of Uttar Pradesh');
define('GOVT_NAME_HI', 'उत्तर प्रदेश सरकार');
define('BASE_URL', '/prahari');
define('SITE_LAST_UPDATED', '2026-07-12'); // Ref 5.1.5 - update on every content change
define('SUPPORT_EMAIL', 'support-prahari@uppwd.gov.in');
define('SUPPORT_PHONE', '+91-522-XXXXXXX');

// ---------------------------------------------------------------
// DEMO data store (Ref 5.1.2 / 5.4.1 style ownership + WIM info)
// Swap for real DB in production.
// ---------------------------------------------------------------
define('DB_DEMO_USERS', __DIR__ . '/demo_users.json');

function get_demo_users() {
    if (!file_exists(DB_DEMO_USERS)) {
        $seed = [
            [
                'username' => 'pwd_admin',
                'password' => password_hash('Demo@1234', PASSWORD_DEFAULT),
                'user_type' => 'pwd',
                'name' => 'R. K. Sharma',
                'designation' => 'Executive Engineer'
            ],
            [
                'username' => 'contractor01',
                'password' => password_hash('Demo@1234', PASSWORD_DEFAULT),
                'user_type' => 'contractor',
                'name' => 'Ashok Constructions Pvt. Ltd.',
                'designation' => 'Registered Contractor'
            ],
        ];
        file_put_contents(DB_DEMO_USERS, json_encode($seed, JSON_PRETTY_PRINT));
    }
    return json_decode(file_get_contents(DB_DEMO_USERS), true);
}

function current_lang() {
    if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'hi'])) {
        $_SESSION['lang'] = $_GET['lang'];
    }
    return $_SESSION['lang'] ?? 'en';
}

function is_logged_in() {
    return isset($_SESSION['user']);
}

function require_login() {
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/login.php');
        exit;
    }
}
