<?php
session_start();

$users = json_decode(file_get_contents("users.json"), true);
$current_user = null;

if (isset($_SESSION['userid']) && isset($users[$_SESSION['userid']])) {
    $current_user = $users[$_SESSION['userid']];
}

$isAdmin = $current_user['admin'] ?? false;

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

?>
