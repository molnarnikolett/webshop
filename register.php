<?php
$username = $_POST['username'] ?? "";
$email = $_POST['email'] ?? "";
$password = $_POST['password'] ?? "";
$validatepassword = $_POST['validatepassword'] ?? "";
$message = "";

function isUsernameUnique($username, $users) {
    foreach ($users as $user) {
        if (strtolower($user['username']) === strtolower($username)) {
            return false;
        }
    }
    return true;
}

if (!empty($_POST)) {

    $users = json_decode(json: file_get_contents(filename: 'users.json'), associative: true);

    $errors = [];

    if (trim(string: $username) === "") $errors["username"] = "You must give a username";
    else if (strlen(string: trim(string: $username)) < 3) $errors["username"] = "The username should be at least 3 characters long";
    else if (strlen(string: trim(string: $username)) > 18) $errors["username"] = "The username should be maximum 18 characters long";
    else if (!isUsernameUnique(trim(string: $username), $users)) $errors["username"] = "The username should be unique";

    if (trim($email) === "") {
        $errors["email"] = "You must give an email address";
    } else if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors["email"] = "E-mail is not in a valid format: (username@example.com)";
    }

    if (trim(string: $password) === "") $errors["password"] = "You must give a password";
    else if (strlen(string: trim(string: $password)) < 8) $errors["password"] = "The password should be at least 8 characters long";
    else if (strlen(string: trim(string: $password)) > 15) $errors["password"] = "The password should be maximum 18 characters long";
    else if (!preg_match('/[A-Z]/', $password)) $errors["password"] = "Password must contain at least one uppercase letter.";
    else if (!preg_match('/[a-z]/', $password)) $errors["password"] = "Password must contain at least one lowercase letter.";
    else if (!preg_match('/[0-9]/', $password)) $errors["password"] = "Password must contain at least one digit.";

    if (trim(string: $validatepassword) === "") $errors["validatepassword"] = "You must give your password again";
    else if ($password !== $validatepassword) {
    $errors['validatepassword'] = "The two passwords should be the same";
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $keys = array_keys($users);
    $numericKeys = array_map('intval', $keys);
    $newUserId = count($numericKeys) > 0 ? max($numericKeys) + 1 : 0;

    if (count($errors) === 0) {
        $users[(string)$newUserId] = [
        'username' => $username,
        'email' => $email,
        'password' => $hashedPassword,
        'admin' => false,
        'purchases' => []
        ];

        file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT | JSON_FORCE_OBJECT));
        $message = "Sikeres regisztráció!";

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
    <title>Register</title>
    <link rel="stylesheet" href="style/register.css" />
</head>
<body>
        <header>
            <h1>PostApocaliptIK Shop</h1>
            <nav>
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <b>Register</b>
            </nav>
        </header>
<body>
    <h1>REGISTER NEW USER</h1>
    <h2>Give your data</h2>
    <?php if ($message): ?>
        <p style="color: green;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form action="register.php" method="POST" novalidate>
        <label for="username">Username:</label>
        <input type="text" name="username" id="username" value="<?= trim(string: $username) ?? "" ?>"><?= $errors["username"] ?? "" ?><br>
        <br>
        <label for="email">Email address:</label>
        <input type="text" name="email" id="email" value="<?= trim(string: $email) ?? "" ?>"><?= $errors["email"] ?? "" ?><br>
        <br>
        <label for="password">Password:</label>
        <input type="password" name="password" id="password" value="<?= trim(string: $password) ?? "" ?>"><?= $errors["password"] ?? "" ?><br>
        <br>
        <label for="validatepassword">Password again:</label>
        <input type="password" name="validatepassword" id="validatepassword" value="<?= trim(string: $validatepassword) ?? "" ?>"><?= $errors["validatepassword"] ?? "" ?><br>
        <br>
        <button type="submit" class = "button">Register</button>
    </form>
    <br>
    <footer>
        2025 PostApocaliptIK Shop
    </footer>
</body>
</html>