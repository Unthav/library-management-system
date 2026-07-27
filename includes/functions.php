<?php
/**
 * Shared helper functions used across the app.
 */

/**
 * Shorthand for safely printing user-supplied / DB-sourced data into HTML.
 * Always use this instead of raw echo to prevent XSS.
 */
function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Basic redirect + stop execution helper.
 */
function redirect_to($location)
{
    header("Location: " . $location);
    exit();
}
