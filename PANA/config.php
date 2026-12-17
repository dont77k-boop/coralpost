<?php
/** CoralPost website configuration — PHP 8.0+ compatible. */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Add a real monitored email address before publishing the public support page.
// Example: define('CORALPOST_SUPPORT_EMAIL', 'support@your-domain.example');
define('CORALPOST_SUPPORT_EMAIL', '');
define('CORALPOST_SITE_NAME', 'CoralPost');
define('CORALPOST_SITE_URL', ''); // Optional canonical URL after you choose your free subdomain.

if (isset($_GET['lang']) && in_array($_GET['lang'], array('ar', 'en'), true)) {
    $_SESSION['coralpost_lang'] = $_GET['lang'];
}

function cp_lang() {
    return isset($_SESSION['coralpost_lang']) ? $_SESSION['coralpost_lang'] : 'ar';
}
function cp_is_ar() {
    return cp_lang() === 'ar';
}
function cp_t($ar, $en) {
    return cp_is_ar() ? $ar : $en;
}
function cp_url($file, $anchor = '') {
    return htmlspecialchars($file . '?lang=' . cp_lang() . $anchor, ENT_QUOTES, 'UTF-8');
}
function cp_e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
