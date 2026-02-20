<?php
session_start();

/* Destroy session */
$_SESSION = [];
session_destroy();

/* Delete cart cookie */
if(isset($_COOKIE['resort_cart'])){
    setcookie("resort_cart", "", time()-3600, "/");
}

/* Redirect */
header("Location: rooms.php");
exit();
?>