<?php
session_start();
include "users.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(isset($users[$email]) && $users[$email]['password'] == $password){

        session_regenerate_id(true);
        $_SESSION['user'] = $users[$email]['name'];
        header("Location: payment.php");
        exit();

    } else {
        $error = "Invalid Login Credentials";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Customer Login</title>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #6a0dad, #b57edc, #e6ccff);
}

/* Glass effect container */
.login-box {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(15px);
    padding: 40px;
    border-radius: 20px;
    width: 350px;
    box-shadow: 0 15px 35px rgba(106, 13, 173, 0.4);
    text-align: center;
}

h2 {
    color: white;
    margin-bottom: 25px;
}

/* Input fields */
input {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 10px;
    border: none;
    outline: none;
    font-size: 14px;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(45deg, #8a2be2, #c084fc);
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 15px;
    transition: 0.3s;
}

button:hover {
    background: linear-gradient(45deg, #6a0dad, #a855f7);
}

/* Error message */
.error {
    color: #ffdddd;
    background: rgba(255, 0, 0, 0.2);
    padding: 8px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 14px;
}

/* Back link */
.back-link {
    margin-top: 15px;
    display: block;
    color: white;
    text-decoration: none;
    font-size: 14px;
}

.back-link:hover {
    text-decoration: underline;
}
</style>

</head>
<body>

<div class="login-box">
    <h2>🔐 Customer Login</h2>

    <?php if(isset($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <input type="email" name="email" placeholder="Enter Email" required>
        <input type="password" name="password" placeholder="Enter Password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <a class="back-link" href="rooms.php">⬅ Back to Rooms</a>
</div>

</body>
</html>