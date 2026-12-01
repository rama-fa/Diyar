<?php
/* DIYAR | دِيار — Log out
   Ends the session, then returns to the home page.
*/

require 'auth.php';

// 1) Remove all data stored in the session
$_SESSION = [];

// 2) Delete the session cookie from the browser
$params = session_get_cookie_params();
setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);

// 3) Delete the session file on the server
session_destroy();

header('Location: index.php');
exit;