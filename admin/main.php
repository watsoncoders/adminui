<?php
/**
 * iBOS Legacy Admin Entry Point (Wrapper)
 * טוען את מערכת iBOS המקורית ממיקום קבוע
 *
 * Author: pablo rotem
 * PHP: 8.3
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * ===============================
 * הגדרת נתיבים מוחלטים
 * ===============================
 */
define('IBOS_ADMIN_ROOT', __DIR__);                     // /admin
define('IBOS_PHP_ROOT', IBOS_ADMIN_ROOT . '/3.0/php'); // /admin/3.0/php

/**
 * בדיקות בטיחות
 */
if (!is_dir(IBOS_PHP_ROOT)) {
    die('❌ iBOS PHP directory not found: ' . IBOS_PHP_ROOT);
}

if (!file_exists(IBOS_PHP_ROOT . '/commonAdmin.php')) {
    die('❌ commonAdmin.php not found in ' . IBOS_PHP_ROOT);
}

/**
 * ===============================
 * טעינת סביבת iBOS
 * ===============================
 */
/** require_once IBOS_PHP_ROOT . '/commonAdmin.php'; */

/**
 * משתנה קריטי – iBOS משתמש בו לנתיבים
 * אסור לשנות שם
 */
$GLOBALS['adminRoot'] = IBOS_PHP_ROOT;

/**
 * ===============================
 * טעינת הממשק הראשי
 * ===============================
 */
require_once IBOS_PHP_ROOT . '/main.php';
