<?php
/**
 * Session guards. Call session_start() BEFORE including this file.
 *
 * These are intentionally simple (relative redirects) so the same file
 * works whether it's included from the site root or from /admin.
 */

function require_login()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function require_admin()
{
    if (!isset($_SESSION['admin_id'])) {
        header("Location: login.php");
        exit();
    }
}
