<?php
session_start();
$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $options = session_get_cookie_params();
    unset($options['lifetime']);
    $options['expires'] = time() - 3600;
    setcookie(session_name(), '', $options);
}

session_destroy();
header('Location: index.php');
exit();
