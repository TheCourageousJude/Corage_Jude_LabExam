<?php
$message = "";
$messageColor = "red";
$loginSuccess = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    if ($email == "" || $password == "") {
        $message = "All fields are required!";
    } else {
        $loginSuccess = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #e5d8c5;
    background-image: url("school_bg.png");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}


.x-container {
    position: absolute;
    width: 100%;
    height: 500px;
    bottom: -120px;
    left: 0;
}

.layer-left {
    position: absolute;
    width: 100%;
    height: 100%;
    background: #7b0000;
    clip-path: polygon(0 100%, 0 65%, 100% 35%, 100% 100%);
}

.layer-right {
    position: absolute;
    width: 100%;
    height: 100%;
    background: #a00000;
    clip-path: polygon(0 35%, 100% 65%, 100% 100%, 0 100%);
}


.container {
    position: relative;
    width: 350px;
    margin: 120px auto;
    background: white;
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
}

h2 {
    text-align: center;
    color: #b22222;
}

label {
    display: block;
    margin-top: 15px;
    font-weight: bold;
    text-align: left;
}

input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: none;
    background: #ddd;
    border-radius: 8px;
}


button {
    display: block;
    margin: 20px auto 0;
    padding: 10px 35px;
    background: #b22222;
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
}

button:hover {
    background: #8b0000;
}

.message {
    text-align: center;
    margin-top: 10px;
    color: <?php echo $messageColor; ?>;
}

a {
    color: #b22222;
    text-decoration: none;
}
</style>
</head>

<body>

<div class="x-container">
    <div class="layer-left"></div>
    <div class="layer-right"></div>
</div>

<div class="container">

<?php if ($loginSuccess): ?>
    <h2 style="color: green;">Login Successful!</h2>
    <p style="text-align:center;">Welcome to the system.</p>
<?php else: ?>

<h2>Log In</h2>

<form method="POST">
    <label>School Email:</label>
    <input type="email" name="email">

    <label>Password:</label>
    <input type="password" name="password">

    <button type="submit">Login</button>
</form>

<div class="message"><?php echo $message; ?></div>

<p style="text-align:center;">
    Don't have an account?
    <a href="register.php">Register here</a>
</p>

<?php endif; ?>

</div>
</body>
</html>