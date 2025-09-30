<?php
require_once 'session.php';
if (!$isAdmin) {
    header("Location: index.php");
    exit;
}
$products = json_decode(json: file_get_contents(filename: 'products.json'), associative: true);
$index = $_GET['index'] ?? null;
$product = $products[$index];

$name = $product['name'] ?? "";
$description = $product['description'];
$price = $product['price'];
$category = $product['category'];
$stock = $product['stock'];
$image = $product['image'];
$allowedCategories = ['Protection', 'Alert', 'Water', 'Medical', 'Tools', 'Energy', 'Gear', 'Communication', 'Food', 'Shelter', 'Lighting'];
$message = "";

if (!empty($_POST)) {

    $errors = [];

    if (trim(string: $name) === "") $errors["name"] = "You must give an item name";
    else if (strlen(string: trim(string: $name)) < 3) $errors["name"] = "The name should be at least 3 characters long";
    else if (strlen(string: trim(string: $name)) > 30) $errors["name"] = "The name should be maximum 30 characters long";

    if (trim(string: $description) === "") $errors["description"] = "You must give a description";
    else if (strlen(string: trim(string: $description)) < 3) $errors["description"] = "The description should be at least 3 characters long";

    if (trim(string: $price) === "") $errors["price"] = "You must give a price";
    else if (filter_var($price, FILTER_VALIDATE_INT) === false) $errors["price"] = "Price must be an integer";
    else if (intval(value: trim(string: $price)) < 0) $errors["price"] = "Price must be more than 0";

    if (trim(string: $category) === "") $errors["category"] = "You must give a category";
    else if (!in_array($category, $allowedCategories)) {
        $errors["category"] = "Invalid category selected.";
    }

    if (trim(string: $stock) === "") $errors["stock"] = "You must give stock information";
    else if (filter_var($stock, FILTER_VALIDATE_INT) === false) $errors["stock"] = "Stock must be an integer";
    else if (intval(value: trim(string: $stock)) <= 0) $errors["stock"] = "Stock must be positive or 0";

    if (trim(string: $image) === "") $errors["image"] = "You must give an image";

    if (count($errors) === 0) {
        $name = $_POST['name'] ?? "";
        $description = $_POST['description'] ?? "";
        $price = $_POST['price'] ?? "";
        $category = $_POST['category'] ?? "";
        $stock = $_POST['stock'] ?? "";
        $image = $_POST['image'] ?? "";

        $products[$index] = [
        'name' => $name,
        'description' => $description,
        'price' => intval($price),
        'category' => $category,
        'stock' => intval($stock),
        'image' => $image,
        'buyers' => $product['buyers']
        ];

        file_put_contents('products.json', json_encode($products, JSON_PRETTY_PRINT));
        $message = "Sikeres módosítás!";

    }else{
        $errors = array_map(callback: fn($e): string => "<span class='error'>$e</span>",array: $errors);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit item</title>
    <link rel="stylesheet" href="style/register.css" />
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
                <?php if($current_user !== null): ?>
                <a href="profile.php">Profile</a>
                <?php endif; ?>
                <a href="logout.php">Log out</a>
            </nav>
        </header>
<body>
    <h1>EDIT ITEM</h1>
    <h2>Modify product data</h2>
    <?php if ($message): ?>
        <p style="color: green;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="POST" novalidate>
    <input type="hidden" name="index" value="<?= htmlspecialchars($index) ?>">
        <label for="name">Name:</label>
        <input type="text" name="name" id="name" value="<?= trim(string: $name) ?? "" ?>"><?= $errors["name"] ?? "" ?><br>
        <label for="description">Description:</label>
        <input type="text" name="description" id="description" value="<?= trim(string: $description) ?? "" ?>"><?= $errors["description"] ?? "" ?><br>
        <label for="price">Price:</label>
        <input type="text" name="price" id="price" value="<?= trim(string: $price) ?? "" ?>"><?= $errors["price"] ?? "" ?><br>
        <label for="category">Category:</label>
        <select name="category" id="category">
            <option value="">-- Select category --</option>
            <option value="Protection" <?= (trim($category) === 'Protection') ? 'selected' : '' ?>>Protection</option>
            <option value="Alert" <?= (trim($category) === 'Alert') ? 'selected' : '' ?>>Alert</option>
            <option value="Water" <?= (trim($category) === 'Water') ? 'selected' : '' ?>>Water</option>
            <option value="Medical" <?= (trim($category) === 'Medical') ? 'selected' : '' ?>>Medical</option>
            <option value="Tools" <?= (trim($category) === 'Tools') ? 'selected' : '' ?>>Tools</option>
            <option value="Energy" <?= (trim($category) === 'Energy') ? 'selected' : '' ?>>Energy</option>
            <option value="Gear" <?= (trim($category) === 'Gear') ? 'selected' : '' ?>>Gear</option>
            <option value="Communication" <?= (trim($category) === 'Communication') ? 'selected' : '' ?>>Communication</option>
            <option value="Food" <?= (trim($category) === 'Food') ? 'selected' : '' ?>>Food</option>
            <option value="Shelter" <?= (trim($category) === 'Shelter') ? 'selected' : '' ?>>Shelter</option>
            <option value="Lighting" <?= (trim($category) === 'Lighting') ? 'selected' : '' ?>>Lighting</option>
        </select>
        <?= $errors["category"] ?? "" ?><br>
        <label for="stock">Stock:</label>
        <input type="text" name="stock" id="stock" value="<?= trim(string: $stock) ?? "" ?>"><?= $errors["stock"] ?? "" ?><br>
        <label for="image">Image:</label>
        <input type="text" name="image" id="image" value="<?= trim(string: $image) ?? "" ?>"><?= $errors["image"] ?? "" ?><br>
        <button type="submit" class = "button">Save</button>
    </form>
    <br>
    <footer>
        2025 PostApocaliptIK Shop
    </footer>
</body>
</html>