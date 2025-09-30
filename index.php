<?php
    require_once 'session.php';
    $data = json_decode(json: file_get_contents(filename: 'products.json'), associative: true);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="style/index.css" />
</head>
<body>
        <header>
            <h1>PostApocaliptIK Shop</h1>
            <nav>
                <b>Home</b>
                <?php if($isAdmin): ?>
                <a href="newitem.php">Add new item</a>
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
        <h1>Products</h1>
        <form method="GET">
            <label>Category:
                <select name="category">
                    <option value="">-- All --</option>
                    <option value="Protection">Protection</option>
                    <option value="Alert">Alert</option>
                    <option value="Water">Water</option>
                    <option value="Medical">Medical</option>
                    <option value="Tools">Tools</option>
                    <option value="Energy">Energy</option>
                    <option value="Gear">Gear</option>
                    <option value="Communication">Communication</option>
                    <option value="Food">Food</option>
                    <option value="Shelter">Shelter</option>
                    <option value="Lighting">Lighting</option>
                </select>
            </label>
            <label>Min price (HUF):
                <input type="number" name="min_price">
            </label>
            <label>Max price (HUF):
                <input type="number" name="max_price">
            </label>
            <button type="submit" class = "button">Filter</button>
        </form>
        <br>

        <?php
        if (!empty($_GET)) {
            $category = $_GET['category'] ?? '';
            $min_price = $_GET['min_price'] ?? '';
            $max_price = $_GET['max_price'] ?? '';

            $filtered_products = array_filter($data, function ($product) use ($category, $min_price, $max_price) {
                if ($category && $product['category'] !== $category) {
                    return false;
                }
                if ($min_price !== '' && $product['price'] < (int)$min_price) {
                    return false;
                }
                if ($max_price !== '' && $product['price'] > (int)$max_price) {
                    return false;
                }
                return true;
            });

            $products_to_display = $filtered_products;
        } else {
            $products_to_display = $data;
        }
        ?>


        <div id="products">
            <?php if (count($products_to_display) === 0): ?>
                <p>Nincs a keresésnek megfelelő termék.</p>
            <?php else: ?>
                <?php foreach ($products_to_display as $index => $product): ?>
                    <?php if ($product['stock'] == "0"){
                            $isinstock = false;
                            $stockclass = "outofstock";
                    }
                    else {
                        $isinstock = true;
                        $stockclass = "addtocart";
                    }?>
                    <div class="card">
                        <span class="img"><img src="<?php echo 'images/' . $product['image']; ?>" alt="product picture"></span>
                        <span class="name"><?=$product['name']?></span>
                        <span class="price">Price: <?=$product['price']?></span>
                        <span class="status">Stock: <?=$product['stock']?></span>
                        <a class="details" href="product.php?index=<?=$index?>">View details</a>
                        <?php if ($isinstock && $current_user !== null): ?>
                            <a class="<?=$stockclass?>" href="addtocart.php?index=<?=$index?>">Add to cart</a>
                        <?php elseif($current_user !== null): ?>
                            <button class="<?=$stockclass?>" disabled>Out of stock</button>
                        <?php endif; ?>
                        <?php if ($isAdmin): ?>
                            <a class="edit" href="editproduct.php?index=<?=$index?>">Edit item</a>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <br>
        <footer>
            2025 PostApocaliptIK Shop
        </footer>
</body>
</html>