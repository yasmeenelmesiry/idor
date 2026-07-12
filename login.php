<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require "db.php";

if (isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $error = "Please fill all fields";
    } else {

        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && $password === $user['password']) {
            $_SESSION['user'] = $user['username'];
            $_SESSION['user_id'] = $user['id'];

            header("Location: profile.php");
            exit();
        } else {
            $error = "Wrong username or password";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <!-- CSS -->
    <meta name="color-scheme" content="dark">
    <style>
        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
        }

        h1 {
            color: #ffffff;
        }

        body {
            background-color: #000000;
            font-family: Arial;
            text-align: center;
        }

        form {
            background: Gray;
            padding: 90px;
            display: inline-block;
            margin-top: 10px;
            border-radius: 30px;
        }

        input {
            padding: 10px;
            margin: 10px;
            width: 200px;
        }

        button {
            padding: 10px 20px;
            background: #279d2b;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <!-- HTML -->
    <h1>Login</h1>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">
        <input type="text" name="username" required placeholder="Username"><br><br>
        <input type="password" name="password" required placeholder="Password"><br><br>
        <button name="login">Login</button>
    </form>


</body>

</html>