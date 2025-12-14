<?php
// ===========================
// INITIAL SETUP
// ===========================
$errors = [
    "name" => "",
    "email" => "",
    "password" => "",
    "confirm_password" => "",
    "file" => ""
];

$success_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form inputs
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    $valid = true;

    // ===========================
    // VALIDATION
    // ===========================

    // Name validation
    if (empty($name)) {
        $errors["name"] = "Name is required.";
        $valid = false;
    }

    // Email validation
    if (empty($email)) {
        $errors["email"] = "Email is required.";
        $valid = false;
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "Invalid email format.";
        $valid = false;
    }

    // Password validation
    if (empty($password)) {
        $errors["password"] = "Password is required.";
        $valid = false;
    } else {
        if (strlen($password) < 6) {
            $errors["password"] = "Password must be at least 6 characters.";
            $valid = false;
        }
        if (!preg_match("/[!@#$%^&*]/", $password)) {
            $errors["password"] = "Password must contain at least one special character.";
            $valid = false;
        }
    }

    // Confirm Password
    if ($password !== $confirm_password) {
        $errors["confirm_password"] = "Passwords do not match.";
        $valid = false;
    }

    // ===========================
    // IF VALID — PROCESS REGISTRATION
    // ===========================

    if ($valid) {

        $file = "users.json";

        // Check if file exists
        if (!file_exists($file)) {
            $errors["file"] = "JSON file not found!";
            $valid = false;
        } else {

            // Read the file
            $json_data = file_get_contents($file);

            if ($json_data === false) {
                $errors["file"] = "Error reading user file.";
                $valid = false;
            } else {

                // Decode JSON
                $users = json_decode($json_data, true);

                if (!is_array($users)) {
                    $users = [];
                }

                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Create user array
                $new_user = [
                    "name" => $name,
                    "email" => $email,
                    "password" => $hashed_password
                ];

                // Add to users array
                $users[] = $new_user;

                // Encode back to JSON
                $updated_json = json_encode($users, JSON_PRETTY_PRINT);

                // Write to file
                if (file_put_contents($file, $updated_json) === false) {
                    $errors["file"] = "Error writing to JSON file.";
                } else {
                    $success_message = "Registration successful!";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f6fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form {
            background: white;
            padding: 25px;
            width: 380px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        label { font-weight: bold; }
        input {
            width: 100%;
            padding: 10px;
            margin: 6px 0 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .error {
            color: red;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .success {
            color: green;
            font-weight: bold;
            margin-bottom: 10px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #005ec2;
        }
    </style>
</head>

<body>

<form action="" method="POST">
    <h2>User Registration</h2>

    <?php if ($success_message): ?>
        <div class="success"><?= $success_message ?></div>
    <?php endif; ?>

    <label>Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
    <div class="error"><?= $errors["name"] ?></div>

    <label>Email</label>
    <input type="text" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
    <div class="error"><?= $errors["email"] ?></div>

    <label>Password</label>
    <input type="password" name="password">
    <div class="error"><?= $errors["password"] ?></div>

    <label>Confirm Password</label>
    <input type="password" name="confirm_password">
    <div class="error"><?= $errors["confirm_password"] ?></div>

    <div class="error"><?= $errors["file"] ?></div>

    <button type="submit">Register</button>
</form>

</body>
</html>
