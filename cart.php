<?php
session_start();

/* -------- ROOM DATA -------- */
$rooms = [
    101 => ["name" => "Standard Room", "price" => 2500, "type" => "Standard"],
    102 => ["name" => "Deluxe Room", "price" => 4000, "type" => "Deluxe"],
    103 => ["name" => "Super Deluxe", "price" => 5500, "type" => "Deluxe"],
    104 => ["name" => "Executive Room", "price" => 6000, "type" => "Executive"],
    105 => ["name" => "Luxury Suite", "price" => 8500, "type" => "Suite"],
    106 => ["name" => "Presidential Suite", "price" => 15000, "type" => "Suite"],
    107 => ["name" => "Family Room", "price" => 7000, "type" => "Family"],
    108 => ["name" => "Beach View Room", "price" => 9500, "type" => "Premium"],
    109 => ["name" => "Pool View Room", "price" => 8000, "type" => "Premium"],
    110 => ["name" => "Garden View Room", "price" => 5000, "type" => "Standard"],
    111 => ["name" => "Villa Cottage", "price" => 12000, "type" => "Villa"],
    112 => ["name" => "Honeymoon Suite", "price" => 11000, "type" => "Suite"],
    113 => ["name" => "Twin Sharing Room", "price" => 3500, "type" => "Standard"],
    114 => ["name" => "Penthouse Suite", "price" => 18000, "type" => "Luxury"],
    115 => ["name" => "Budget Room", "price" => 2000, "type" => "Budget"]
];

$total = 0;

if(isset($_COOKIE['resort_cart'])){
    $cart = json_decode($_COOKIE['resort_cart'], true);
} else {
    $cart = [];
}

/* -------- PROCEED BUTTON LOGIC -------- */
if(isset($_POST['proceed'])){
    if(isset($_SESSION['user'])){
        header("Location: payment.php");
    } else {
        header("Location: login.php");
    }
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Your Selected Rooms</title>
<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #6a0dad, #b57edc, #e6ccff);
}
.container {
    padding: 50px;
}
h2 {
    text-align: center;
    color: white;
    font-size: 32px;
    margin-bottom: 40px;
}
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}
.card {
    background: #f3e8ff;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 12px 30px rgba(106, 13, 173, 0.3);
    transition: 0.4s ease;
    text-align: center;
}
.card:hover {
    transform: translateY(-10px);
    box-shadow: 0 18px 40px rgba(106, 13, 173, 0.5);
}
.card h3 {
    color: #6a0dad;
    margin-top: 0;
}
.type {
    font-size: 14px;
    color: #8a2be2;
}
.price {
    font-size: 18px;
    font-weight: bold;
    color: #4b0082;
}
.total-box {
    margin-top: 40px;
    background: #f3e8ff;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(106, 13, 173, 0.3);
}
button {
    background: linear-gradient(45deg, #8a2be2, #c084fc);
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 16px;
    transition: 0.3s;
}
button:hover {
    background: linear-gradient(45deg, #6a0dad, #a855f7);
}
a {
    text-decoration: none;
    color: #6a0dad;
    font-weight: bold;
}
a:hover {
    text-decoration: underline;
}
</style>
</head>

<body>
<div class="container">
<h2>🛒 Your Selected Rooms</h2>

<?php if(empty($cart)) { ?>
    <div class="total-box">No rooms selected.</div>
<?php } else { ?>

<div class="grid">
<?php foreach($cart as $roomId){
    if(isset($rooms[$roomId])){
        $room = $rooms[$roomId];
        $total += $room['price'];
?>
    <div class="card">
        <h3><?php echo $room['name']; ?></h3>
        <p class="type">Type: <?php echo $room['type']; ?></p>
        <p class="price">₹ <?php echo $room['price']; ?></p>
    </div>
<?php } } ?>
</div>

<div class="total-box">
    <h3>Total Amount: ₹ <?php echo $total; ?></h3>
    <form method="POST">
        <button name="proceed">Proceed to Payment 💳</button>
    </form>
</div>

<?php } ?>

<div style="text-align:center; margin-top:25px;">
    <a href="rooms.php">⬅ Back to Rooms</a>
</div>

</div>
</body>
</html>