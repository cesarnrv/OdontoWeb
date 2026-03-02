<?php
ini_set("session.use_only_cookies", "1");
ini_set("session.use_trans_sid", "0");
error_reporting(0);
ini_set('display_errors', 0);
session_set_cookie_params(0, "/", $_SERVER["HTTP_HOST"], 0);
session_start();

function isMobile()
{
    return preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"]);
}

if (isMobile()) {
    header("Location: index_movil.php");
    exit;
} else {
    header("Location: home.php");
    exit;
}
?>