<?php
require_once 'session.php';

$products = json_decode(file_get_contents("products.json"), true);
$users = json_decode(file_get_contents("users.json"), true);

$cart = $_SESSION["cart"] ?? [];
$current_user = $_SESSION["userid"] ?? null;

if ($current_user === null || empty($cart)) {
    header("Location: cart.php");
    exit;
}

foreach ($cart as $productIndex => $quantity) {
    if (isset($products[$productIndex])) {
        if ($products[$productIndex]['stock'] >= $quantity) {
            $products[$productIndex]['stock'] = $products[$productIndex]['stock'] - $quantity;

            if (!isset($products[$productIndex]['buyers'])) {
                $products[$productIndex]['buyers'] = [];
            }
            $products[$productIndex]['buyers'][] = $current_user;
        }
        else{
            $quantity = $products[$productIndex]['stock'];
            $products[$productIndex]['stock'] = 0;
                if (!isset($products[$productIndex]['buyers'])) {
                    $products[$productIndex]['buyers'] = [];
                }
            $products[$productIndex]['buyers'][] = $current_user;
        }
    }
    if (isset($users[$current_user])) {
        if (!isset($users[$current_user]['purchases'])) {
            $users[$current_user]['purchases'] = [];
        }
            $purchaseId = count($users[$current_user]['purchases']);
            $users[$current_user]['purchases'][(string)$purchaseId] = [
                'product' => $products[$productIndex]['name'],
                'quantity' => $quantity,
                'date' => date('Y-m-d')
            ];
    }
}

file_put_contents("products.json", json_encode($products, JSON_PRETTY_PRINT));
file_put_contents("users.json", json_encode($users, JSON_PRETTY_PRINT | JSON_FORCE_OBJECT));

$_SESSION["cart"] = [];

header("Location: cart.php?checkout=success");
exit;
