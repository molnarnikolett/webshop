<?php
require_once 'session.php';

$products = json_decode(file_get_contents("products.json"), true);
$cart = $_SESSION["cart"] ?? [];

$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="style/index.css" />
</head>
<body>
        <header>
            <h1>PostApocaliptIK Shop</h1>
            <nav>
                <a href="index.php">Home</a>
                <?php if($isAdmin): ?>
                <a href="newitem.php">Add new item</a>
                <?php endif; ?>
                <b>Cart</b>
                <?php if($current_user !== null): ?>
                <a href="profile.php">Profile</a>
                <?php endif; ?>
                <?php if($current_user !== null): ?>
                <a href="logout.php">Log out</a>
                <?php endif; ?>
                <?php if($current_user === null): ?>
                <a href="login.php">Login</a>
                <?php endif; ?>
                <?php if($current_user === null): ?>
                <a href="register.php">Register</a>
                <?php endif; ?>
            </nav>
        </header>
        <main>
            <h1>Your cart</h1>
            <?php if (empty($cart)): ?>
                <p>Your cart is empty.</p>
            <?php else: ?>
            <ul>
                <?php foreach ($cart as $index => $quantity): ?>
                <?php
                $product = $products[$index];
                $subtotal = $product["price"] * $quantity;
                $total += $subtotal;
                ?>
                <li>
                    <?= htmlspecialchars($product["name"]) ?> x <?= $quantity ?>
                    = <?= number_format($subtotal, 2) ?>
                </li>
                <?php endforeach; ?>
            </ul>

            <p><strong>Total:</strong> <?= number_format($total, 2) ?> HUF</p>
            <?php endif; ?>
            <form action="checkout.php" method="post">
                <button type="submit" class="button">Checkout</button>
            </form>
            <?php if (isset($_GET['checkout']) && $_GET['checkout'] === 'success'): ?>
                <p class="success">Purchase successful! Thank you!</p>
            <?php endif; ?>
        </main>
        <footer>
            2025 PostApocaliptIK Shop
        </footer>
</body>
</html>