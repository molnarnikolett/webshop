<?php
    $users = json_decode(json: file_get_contents(filename: 'users.json'), associative: true);
    require_once 'session.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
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
            <?php if($current_user !== null): ?>
            <a href="cart.php">Cart</a>
            <?php endif; ?>
            <b>Profile</b>
            <?php if($current_user !== null): ?>
            <a href="logout.php">Log out</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>
        <h1>Welcome, <?=$current_user['username']?>!</h1>
        <p>Email: <?=$current_user['email']?></p>
        <h2>Your purchases:</h2>
        <div>
            <?php foreach($current_user['purchases'] as $index => $purchase): ?>
                <p><?=$purchase['product']?> - <?=$purchase['date']?> - <?=$purchase['quantity']?> pcs</p>
            <?php endforeach; ?>
        </div>
    </main>
    <br>
    <footer>
        2025 PostApocaliptIK Shop
    </footer>
</body>
</html>