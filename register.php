<?php
session_start();
require_once "config/database.php";
$error = "";
$success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password =  $_POST["password"] ?? "";
    $confirmPassword =
    $_POST["confirm_password"] ?? "";
    if ($name === "" || $email === "" || $password === ""){
        $error = "Please fill in all finelds.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $error = "Invalid email adderss. ";
    }
    elseif (strlen($password) < 8){
        $error = "Password must contain at least 8 characters.";
    }
    elseif ($password !== $confirmPassword){
        $error = "Passowrd do not macht.";
    }
    else{
        $check = $pdo->prepare(
            " SELECT * FROM users WHERE email = ?"
        );
        $check->execute([$email]);
        if ($check->fetch()) {
            $error = "This email is already registered.";
        }
        else {
            //Hash password
            $hashedPassword = password_hash(
                $password,
                PASSWORD_DEFAULT
            );
            //Insert new user
            $sql = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $name,
                $email,
                $hashedPassword
            ]);
            $success = "Account created successfully!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="login-container">

    <div class="login-box">

        <h1>Create Account</h1>

        <p class="subtitle">Join us today</p>

        <?php if ($error !== ""): ?>
            <p class="error-message">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <?php if ($success !== ""): ?>
            <p class="success-message">
                <?= htmlspecialchars($success) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="register.php">

            <div class="input-group">
                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    placeholder="Enter your name"
                    required
                >
            </div>

            <div class="input-group">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Enter your email"
                    required
                >
            </div>

            <div class="input-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="At least 8 characters"
                    required
                >
            </div>

            <div class="input-group">
                <label for="confirm_password">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    placeholder="Confirm your password"
                    required
                >
            </div>

            <button type="submit" class="login-btn">
                Register
            </button>

        </form>

        <p class="register-link">
            Already have an account?
            <a href="index.php">Login</a>
        </p>

    </div>

</div>

<script src="js/script.js"></script>

</body>
</html>