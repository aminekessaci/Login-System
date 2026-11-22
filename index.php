<!DOCTAYPE html>
<html lang="en">
    <head>
    <meta charset ="UTF-8">
    <meta name ="viewport" content= "width=device-width,initial-scale=1.0">
   <link rel="stylesheet" href="css/style.css">
    <title>Login System</title>
</head>
<body>
    <div class="login-container">
<div class="login-box">
        <h1>Welcome Back</h1>
        <p class="subtitle">Please Login to your account</p>
    <form action="" method="POST">
        <div class="input-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" placeholder="Enter your Email" required>
</div>
<div class="input-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your Password" required>
</div>
        <button type="submit" class="login-btn">Login</button>
</form>
<p>Don't have an account? <a href="register.php">register</a></p>
</div>
</body>
</html>

<?php

session_start();

require_once "config/database.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $error = "Please fill in all fields.";

    } else {

        // Find user by email

        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([$email]);

        $user = $stmt->fetch();

        // Verify password

        if ($user && password_verify(
            $password,
            $user["password"]
        )) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];

            $_SESSION["user_name"] = $user["name"];

            header("Location: dashboard.php");

            exit;

        } else {

            $error = "Incorrect email or password.";

        }
    }
}

?>

