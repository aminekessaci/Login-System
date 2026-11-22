<?php

require_once "includes/auth.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="login-container">

        <div class="login-box">

            <h1>Welcome!</h1>

            <p class="subtitle">
                Hello,
                <?= htmlspecialchars($_SESSION["user_name"]) ?>
            </p>

            <p>
                You are successfully logged in.
            </p>

            <a href="logout.php" class="login-btn logout-btn">
                Logout
            </a>

        </div>

    </div>

</body>
</html>