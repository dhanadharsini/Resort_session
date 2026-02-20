<?php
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

/* -------- ADD TO COOKIE -------- */

if(isset($_POST['add'])){
    
    $roomId = $_POST['room_id'];

    if(isset($_COOKIE['resort_cart'])){
        $cart = json_decode($_COOKIE['resort_cart'], true);
    } else {
        $cart = [];
    }

    $cart[] = $roomId;

    setcookie("resort_cart", json_encode($cart), time() + (86400 * 7), "/");

    header("Location: rooms.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Luxury Resort Rooms</title>

<style>

/* -------- BACKGROUND -------- */
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #6a0dad, #b57edc, #e6ccff);
}

/* -------- CONTAINER -------- */
.container {
    padding: 50px;
}

h2 {
    text-align: center;
    color: white;
    font-size: 32px;
    margin-bottom: 40px;
    letter-spacing: 1px;
}
h1{
     text-align: center;
    color: white;
    font-size: 32px;
    margin-bottom: 40px;
    letter-spacing: 1px;
}

/* -------- GRID -------- */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

/* -------- CARD -------- */
.card {
    background: #f3e8ff;
    border-radius: 20px;
    padding: 25px;
    box-shadow: 0 12px 30px rgba(106, 13, 173, 0.3);
    transition: 0.4s ease;
    text-align: center;
}

.card:hover {
    box-shadow: 0 18px 40px rgba(106, 13, 173, 0.5);
}

/* -------- TEXT -------- */
.card h3 {
    color: #6a0dad;
    margin-top: 0;
    font-size: 20px;
}

.type {
    font-size: 14px;
    color: #8a2be2;
}

.price {
    font-size: 18px;
    font-weight: bold;
    margin: 10px 0;
    color: #4b0082;
}

/* -------- BUTTON -------- */
button {
    background: linear-gradient(45deg, #8a2be2, #c084fc);
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 12px;
    cursor: pointer;
    font-size: 14px;
    transition: 0.3s;
}

button:hover {
    background: linear-gradient(45deg, #6a0dad, #a855f7);
}

/* -------- CART LINK -------- */
.cart-link {
    display: block;
    text-align: center;
    margin-top: 40px;
    font-size: 18px;
    color: white;
    text-decoration: none;
    font-weight: bold;
}

.cart-link:hover {
    text-decoration: underline;
}

</style>
</head>

<body>

<div class="container">
<h1>CORAL BLOOM RESORT</h1>
<h2>💜 Explore Our Lavender Luxury Rooms 💜</h2>

<div class="grid">

<?php foreach($rooms as $id => $room){ ?>

    <div class="card">
        <h3><?php echo $room['name']; ?></h3>
        <p class="type">Type: <?php echo $room['type']; ?></p>
        <p class="price">₹ <?php echo $room['price']; ?> / night</p>

        <form method="POST">
            <input type="hidden" name="room_id" value="<?php echo $id; ?>">
            <button type="submit" name="add">Add to Cart</button>
        </form>
    </div>

<?php } ?>

</div>

<a class="cart-link" href="cart.php">🛒 View Selected Rooms</a>

</div>

</body>
</html>