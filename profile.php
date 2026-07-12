<?php
session_start();
require "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


$id = $_GET['id']; //$id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);

$user = $stmt->fetch();

if (!$user) {
    die("User not found");
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Profile</title>
</head>

<body>

    <h2>Employee Profile</h2>

    <p><strong>ID:</strong> <?= $user['id']; ?></p>
    <p><strong>Name:</strong> <?= $user['name']; ?></p>
    <p><strong>Username:</strong> <?= $user['username']; ?></p>
    <p><strong>Email:</strong> <?= $user['email']; ?></p>

</body>

</html>