<?php
session_start();
include "users.php";

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    if(isset($users[$email]) && $users[$email]['password'] == $password){
        $_SESSION['user'] = $users[$email]['name'];
        header("Location: payment.php");
        exit();
    } else {
        $error = "Invalid Login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<style>
body { font-family: Arial; background:#f3e8ff; }
.container { width:350px; margin:100px auto; background:white; padding:30px; border:1px solid #ddd; border-radius:6px; }
input { width:100%; padding:8px; margin:10px 0; }
button { padding:6px 12px; background:#7e57c2; color:white; border:none; }
.error { color:red; }
</style>
</head>
<body>

<div class="container">
<h2>Login</h2>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit" name="login">Login</button>
</form>
</div>

</body>
</html>