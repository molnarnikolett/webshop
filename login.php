<?php
session_start();

$loginerror = '';

if (!isset($_SESSION['userid']) && count($_POST) > 0) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $users = json_decode(file_get_contents("users.json"), true);
    $filtered = array_filter($users, fn($u) => $u['username'] === $username);
    $ids = array_keys($filtered);

    if (!empty($ids)) {
        $id = $ids[0];
        if (password_verify($password, $users[$id]['password'])) {
            $_SESSION['userid'] = $id;
            header('Location: index.php');
            exit;
        } else {
            $loginerror = "Incorrect password.";
        }
    } else {
        $loginerror = "Username not found.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style/register.css" />
</head>
<body>
    <header>
        <h1>PostApocaliptIK Shop</h1>
        <nav>
            <a href="index.php">Home</a>
            <b>Login</b>
            <a href="register.php">Register</a>
        </nav>
    </header>
    <main>
        <h1>Login</h1>
        <form action="login.php" method="post">
            <label for="username">Username: </label><input type="text" name="username" id="username"><br>
            <label for="password">Password: </label><input type="password" name="password" id="password"><br>
            <button type="submit" class="button">Login</button>
        </form>
        <span style='color:red'><?= $loginerror ?? '' ?></span>
    </main>
    <footer>
        2025 PostApocaliptIK Shop
    </footer>
</body>
</html>