<?php
session_start();
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();//διαγράφω όλες τις μεταβλητές του session και, αν η εφαρμογή χρησιμοποιεί cookies για το session ID, διαγράφω και το σχετικό cookie από τον browser.
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();
header("Location: index.php");
exit;