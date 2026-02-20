<?php
session_start();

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
$cart = [];
$total = 0;

if(isset($_COOKIE['resort_cart'])){
    $cart = json_decode($_COOKIE['resort_cart'], true);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Selected Rooms</title>
<style>
body { font-family: Arial; background:#f3e8ff; margin:0; }
.top-bar { background:#7e57c2; color:white; padding:10px 20px; text-align:right; }
.top-bar a { color:white; text-decoration:none; margin-left:10px; }
.container { width:85%; margin:30px auto; }
.card { background:white; padding:15px; margin:10px 0; border:1px solid #ddd; border-radius:6px; }
.button { padding:6px 12px; background:#7e57c2; color:white; text-decoration:none; border-radius:4px; }
.total { font-weight:bold; margin-top:20px; }
</style>
</head>
<body>

<?php if(isset($_SESSION['user'])){ ?>
<div class="top-bar">
    Welcome, <?php echo $_SESSION['user']; ?> |
    <a href="logout.php">Logout</a>
</div>
<?php } ?>

<div class="container">
<h2>Selected rooms</h2>

<?php
if(empty($cart)){
    echo "<p>Cart is empty.</p>";
} else {
    foreach($cart as $id){
        $room = $rooms[$id];
        $total += $room['price'];
?>
<div class="card">
    <h3><?php echo $room['name']; ?></h3>
    <p>Type: <?php echo $room['type']; ?></p>
    <p>Price: ₹<?php echo $room['price']; ?></p>
</div>
<?php } ?>

<div class="total">Total: ₹<?php echo $total; ?></div>
<br>
<a class="button" href="payment.php">Proceed to Payment</a>
<?php } ?>

<br><br>
<a class="button" href="rooms.php">Back to Rooms</a>
</div>

</body>
</html>