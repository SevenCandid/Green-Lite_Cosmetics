<?php
/**
 * Global Utility Functions
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in as admin
 */
function isAdmin()
{
    return isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin';
}

/**
 * Redirect to login if not admin
 */
function requireAdmin()
{
    if (!isAdmin()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * Fetch shop settings from database
 */
function getShopSettings($pdo, $shop_id)
{
    $stmt = $pdo->prepare("SELECT * FROM shops WHERE id = ?");
    $stmt->execute([$shop_id]);
    return $stmt->fetch();
}

/**
 * Sanitize output for HTML
 */
function e($text)
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Format price
 */
function formatPrice($price)
{
    return 'GH₵' . number_format($price, 2);
}

/**
 * Short price for compact stats
 */
function formatShortPrice($val)
{
    if ($val >= 1000000)
        return 'GH₵' . round($val / 1000000, 1) . 'M';
    if ($val >= 1000)
        return 'GH₵' . round($val / 1000, 1) . 'K';
    return 'GH₵' . number_format($val, 0);
}

/**
 * Get site content value
 */
/**
 * Format Hero Title for Brand Coloring
 * Split by '|' character. 1st part white, 2nd part primary color.
 */
function formatHeroTitle($title)
{
    $parts = explode('|', $title);
    if (count($parts) > 1) {
        return e($parts[0]) . ' <span class="text-primary italic">' . e($parts[1]) . '</span>';
    }
    return e($title);
}

function getContent($pdo, $shop_id, $section, $key, $default = '')
{
    $stmt = $pdo->prepare("SELECT content_value FROM site_content WHERE shop_id = ? AND section = ? AND content_key = ?");
    $stmt->execute([$shop_id, $section, $key]);
    $result = $stmt->fetch();
    return $result ? $result['content_value'] : $default;
}
?>