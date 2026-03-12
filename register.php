<?php
// Start the session so we can store login info
session_start();

// If user is already logged in, send them to the dashboard
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit();
}

$error = "";    // Will hold error messages
$success = "";  // Will hold success messages

// This runs when the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // trim() removes extra spaces from the beginning and end
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Make sure both fields are filled in
    if (empty($username) || empty($password)) {
        $error = "Both fields are required.";
    } else {

        // Load existing users from users.json
        $users = json_decode(file_get_contents('users.json'), true);

        // Check if username already exists
        $userExists = false;
        foreach ($users as $user) {
            if ($user['username'] === $username) {
                $userExists = true;
                break;
            }
        }

        if ($userExists) {
            $error = "Username already taken. Please choose another.";
        } else {
            // password_hash() safely scrambles the password before saving
            $newUser = [
                'username' => $username,
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ];

            // Add new user to the list and save back to users.json
            $users[] = $newUser;
            file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));

            $success = "Account created! You can now log in.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register – NoteKeeper</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Georgia', serif;
            background: #f5f0e8;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #fffdf7;
            border: 2px solid #d4c9a8;
            border-radius: 4px;
            padding: 40px;
            width: 100%;
            max-width: 400px;
            box-shadow: 4px 4px 0 #c9b99a;
        }

        .logo {
            text-align: center;
            font-size: 28px;
            font-weight: bold;
            color: #3d2b1f;
            margin-bottom: 6px;
            letter-spacing: -1px;
        }

        .subtitle {
            text-align: center;
            color: #8a7260;
            font-size: 13px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #3d2b1f;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #c9b99a;
            border-radius: 3px;
            font-size: 15px;
            font-family: inherit;
            background: #faf7f0;
            color: #3d2b1f;
            margin-bottom: 18px;
            transition: border-color 0.2s;
        }

        input:focus {
            outline: none;
            border-color: #8a6a4a;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #3d2b1f;
            color: #f5f0e8;
            font-size: 15px;
            font-family: inherit;
            font-weight: bold;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            letter-spacing: 0.5px;
            transition: background 0.2s;
        }

        button:hover { background: #5c3d2e; }

        .error {
            background: #fde8e8;
            border: 1px solid #e0a0a0;
            color: #8b2020;
            padding: 10px 14px;
            border-radius: 3px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .success {
            background: #e8f5e8;
            border: 1px solid #a0d0a0;
            color: #205020;
            padding: 10px 14px;
            border-radius: 3px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #8a7260;
        }

        .footer-link a { color: #5c3d2e; text-decoration: none; font-weight: bold; }
        .footer-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="card">
    <div class="logo">📓 NoteKeeper</div>
    <div class="subtitle">Create your account</div>

    <!-- Show error or success message if there is one -->
    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <!-- Registration form -->
    <form method="POST" action="register.php">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Choose a username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Choose a password" required>

        <button type="submit">Create Account</button>
    </form>

    <div class="footer-link">
        Already have an account? <a href="login.php">Log in</a>
    </div>
</div>
</body>
</html>
