<?php
session_start();

/* Security Check */
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

/* -------- DELETE CART COOKIE -------- */
if(isset($_COOKIE['resort_cart'])){
    setcookie("resort_cart", "", time() - 3600, "/");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Payment Confirmation</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #6a0dad, #b57edc, #e6ccff);
}
.box {
    width: 50%;
    margin: 120px auto;
    background: #f3e8ff;
    padding: 40px;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(106, 13, 173, 0.4);
    text-align: center;
}
h2 {
    color: #6a0dad;
}
p {
    color: #4b0082;
    font-size: 18px;
}
a {
    background: linear-gradient(45deg, #8a2be2, #c084fc);
    color: white;
    padding: 12px 25px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    display: inline-block;
    margin-top: 20px;
    transition: 0.3s;
}
a:hover {
    background: linear-gradient(45deg, #6a0dad, #a855f7);
}
</style>

</head>
<body>

<div class="box">
    <h2>💳 Payment Successful!</h2>
    <p>Thank you, <?php echo $_SESSION['user']; ?> 💜</p>
    <p>Your booking has been confirmed.</p>
    <p>🛒 Cart has been cleared successfully.</p>

    <a href="rooms.php">Book More Rooms</a>
</div>

</body>
</html>