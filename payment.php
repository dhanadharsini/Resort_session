<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

/* Delete cart cookie after payment */
if(isset($_COOKIE['resort_cart'])){
    setcookie("resort_cart", "", time()-3600, "/");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment</title>
<style>
body { font-family: Arial; background:#f3e8ff; margin:0; }
.top-bar { background:#7e57c2; color:white; padding:10px 20px; text-align:right; }
.top-bar a { color:white; text-decoration:none; margin-left:10px; }
.container { width:500px; margin:100px auto; background:white; padding:30px; border:1px solid #ddd; border-radius:6px; text-align:center; }
.button { padding:6px 12px; background:#7e57c2; color:white; text-decoration:none; border-radius:4px; }
</style>
</head>
<body>

<div class="top-bar">
    Welcome, <?php echo $_SESSION['user']; ?> |
    <a href="logout.php">Logout</a>
</div>

<div class="container">
<h2>Payment Successful</h2>
<p>Your booking is confirmed.</p>
<p>Cart cleared successfully.</p>

<a class="button" href="rooms.php">Book Rooms Again</a>
</div>

</body>
</html>