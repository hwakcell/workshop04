<?php
// registration.php (Beginner Friendly Version)

$errors = [];
$success = "";
$name = "";
$email = "";

// JSON file name
$file = "users.json";

// Create users.json if it does not exist
if (!file_exists($file)) {
    file_put_contents($file, json_encode([]));
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form values
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Simple validation
    if ($name == "") {
        $errors['name'] = "Name is required";
    }

    if ($email == "") {
        $errors['email'] = "Email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Email is not valid";
    }

    if ($password == "") {
        $errors['password'] = "Password is required";
    } elseif (strlen($password) < 6) {
        $errors['password'] = "Password must be at least 6 characters";
    }

    if ($password != $confirm) {
        $errors['confirm'] = "Passwords do not match";
    }

    // If no errors, save data
    if (empty($errors)) {

        // Read existing users
        $users = json_decode(file_get_contents($file), true);

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // New user data
        $users[] = [
            "name" => $name,
            "email" => $email,
            "password" => $hashedPassword
        ];

        // Save to JSON file
        file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT));

        $success = "Registration successful!";
        $name = "";
        $email = "";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <style>
        body { font-family: Arial; }
        .error { color: red; }
        .success { color: green; }
        label { display: block; margin-top: 10px; }
    </style>
    <link rel="stylesheet" href="form01.css">
</head>
<body>

<h2>User Registration</h2>

<?php if ($success != "") { ?>
    <p class="success"><?php echo $success; ?></p>
<?php } ?>

<form method="post">

    <label>Name</label>
    <input type="text" name="name" value="<?php echo $name; ?>">
    <div class="error"><?php echo $errors['name'] ?? ""; ?></div>

    <label>Email</label>
    <input type="email" name="email" value="<?php echo $email; ?>">
    <div class="error"><?php echo $errors['email'] ?? ""; ?></div>

    <label>Password</label>
    <input type="password" name="password">
    <div class="error"><?php echo $errors['password'] ?? ""; ?></div>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password">
    <div class="error"><?php echo $errors['confirm'] ?? ""; ?></div>

    <br>
    <button type="submit">Register</button>

</form>

</body>
</html>
