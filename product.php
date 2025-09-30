<?php
    $products = json_decode(json: file_get_contents(filename: 'products.json'), associative: true);
    require_once 'session.php';
    $index = $_GET['index'] ?? null;
    $product = $products[$index];
    $users = json_decode(json: file_get_contents(filename: 'users.json'), associative: true);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product details</title>
    <link rel="stylesheet" href="style/product.css" />
</head>
<body>
        <header>
            <h1>PostApocaliptIK Shop</h1>
            <nav>
                <a href="index.php">Home</a>
                <?php if($isAdmin): ?>
                <a href="karakterek.html">Add new item</a>
                <?php endif; ?>
                <?php if($current_user !== null): ?>
                <a href="cart.php">Cart</a>
                <?php endif; ?>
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
        <br>
        <main>
            <div class="card">
                <div class="card-column">
                    <span class="name"><?=$product['name']?></span>
                    <span class="img"><img src="<?php echo 'images/' . $product['image']; ?>" alt="product picture"></span>
                </div>
                <div class="card-column">
                    <span><?=$product['description']?></span>
                    <span>Price: <?=$product['price']?></span>
                    <span>Stock: <?=$product['stock']?></span>
                </div>
            </div>
            <br>
            <div>
                <?php if ($product['stock']!==0 && $current_user !== null): ?>
                    <a class="addtocart" href="addtocart.php?index=<?=$index?>">Add to cart</a>
                <?php elseif($current_user !== null): ?>
                    <button class="outofstock" disabled>Out of stock</button>
                <?php endif; ?>
                <?php if ($isAdmin): ?>
                    <a class="edit" href="editproduct.php?index=<?=$index?>">Edit item</a>
                <?php endif; ?>
            </div>
            <?php if($isAdmin===false && $current_user !== null): ?>
            <h2>Your purchases of this item:</h2>
            <div>
                <?php foreach($current_user['purchases'] as $id => $purchase): ?>
                    <?php if($purchase['product'] == $product['name']): ?>
                        <p><?=$purchase['date']?> - <?=$purchase['quantity']?> pcs</p>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>           
            <?php if($isAdmin): ?>
            <h2>All purchases of this item:</h2>
                <?php foreach($users as $userid => $user): ?>
                    <?php foreach($user['purchases'] as $id => $purchase): ?>
                        <?php if($purchase['product'] == $product['name']): ?>
                            <p><?=$user['username']?> - <?=$purchase['date']?> - <?=$purchase['quantity']?> pcs</p>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            <?php endif; ?>
       </main>
        <br>
        <footer>
            2025 PostApocaliptIK Shop
        </footer>
</body>
</html>
