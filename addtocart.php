<?php
session_start();

if (!isset($_GET["index"])) {
    header("Location: index.php");
    exit();
}

$index = $_GET["index"];
$products = json_decode(file_get_contents("products.json"), true);

if (!isset($products[$index])) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if (!isset($_SESSION["cart"][$index])) {
    $_SESSION["cart"][$index] = 1;
} else {
    $_SESSION["cart"][$index] += 1;
}

header("Location: index.php");
exit();
