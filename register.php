<?php
$message = "";
$messageColor = "red";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST["email"]);
    $fullname = trim($_POST["fullname"]);
    $password = trim($_POST["password"]);
    $contact  = trim($_POST["contact"]);

    if ($email == "" || $fullname == "" || $password == "" || $contact == "") {
        $message = "All fields are required!";
    } else {
        $message = "Registration Successful!";
        $messageColor = "green";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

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
<h2>Registration</h2>

<form method="POST">
    <label>Email Address:</label>
    <input type="email" name="email">

    <label>Name:</label>
    <input type="text" name="fullname">

    <label>Password:</label>
    <input type="password" name="password">

    <label>Contact Number:</label>
    <input type="text" name="contact">

    <button type="submit">Register</button>
</form>

<div class="message"><?php echo $message; ?></div>

<p style="text-align:center;">
    Already have an account?
    <a href="login.php">Log In</a>
</p>
</div>

</body>
</html>