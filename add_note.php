<?php
// Start the session to check if the user is logged in
session_start();

// If not logged in, send to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$currentUser = $_SESSION['username'];
$error = "";

// This runs when the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // trim() cleans up extra spaces from the input
    $title   = trim($_POST['title']);
    $content = trim($_POST['content']);

    // Make sure both fields are filled in
    if (empty($title) || empty($content)) {
        $error = "Both title and content are required.";
    } else {

        // Load all existing notes from notes.json
        $notes = json_decode(file_get_contents('notes.json'), true);

        // Create a new note as an array
        $newNote = [
            'id'       => uniqid(),         // Unique ID for this note (used for deleting)
            'username' => $currentUser,      // Who created this note
            'title'    => $title,
            'content'  => $content,
            'date'     => date('M j, Y · g:i A') // Human-readable date
        ];

        // Add the new note and save back to notes.json
        $notes[] = $newNote;
        file_put_contents('notes.json', json_encode($notes, JSON_PRETTY_PRINT));

        // Go back to the dashboard
        header("Location: dashboard.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Note – NoteKeeper</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Georgia', serif;
            background: #f5f0e8;
            min-height: 100vh;
        }

        .navbar {
            background: #3d2b1f;
            color: #f5f0e8;
            padding: 0 32px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar .logo { font-size: 20px; font-weight: bold; }

        .navbar a {
            color: #f5f0e8;
            text-decoration: none;
            padding: 6px 14px;
            border: 1px solid #c9b99a;
            border-radius: 3px;
            font-size: 13px;
            transition: background 0.2s;
        }

        .navbar a:hover { background: #5c3d2e; }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: #fffdf7;
            border: 2px solid #d4c9a8;
            border-radius: 4px;
            padding: 36px;
            box-shadow: 4px 4px 0 #c9b99a;
        }

        h1 {
            font-size: 22px;
            color: #3d2b1f;
            margin-bottom: 24px;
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
        textarea {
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

        textarea {
            height: 180px;
            resize: vertical; /* User can resize vertically only */
            line-height: 1.6;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #8a6a4a;
        }

        .buttons {
            display: flex;
            gap: 12px;
        }

        button[type="submit"] {
            flex: 1;
            padding: 12px;
            background: #3d2b1f;
            color: #f5f0e8;
            font-size: 15px;
            font-family: inherit;
            font-weight: bold;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: background 0.2s;
        }

        button[type="submit"]:hover { background: #5c3d2e; }

        .cancel-btn {
            flex: 1;
            display: block;
            text-align: center;
            padding: 12px;
            background: #f5f0e8;
            color: #3d2b1f;
            font-size: 15px;
            font-family: inherit;
            font-weight: bold;
            border: 1.5px solid #c9b99a;
            border-radius: 3px;
            text-decoration: none;
            transition: background 0.2s;
        }

        .cancel-btn:hover { background: #e8e0d0; }

        .error {
            background: #fde8e8;
            border: 1px solid #e0a0a0;
            color: #8b2020;
            padding: 10px 14px;
            border-radius: 3px;
            font-size: 13px;
            margin-bottom: 18px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="logo">📓 NoteKeeper</div>
    <a href="dashboard.php">← Back to Notes</a>
</nav>

<div class="container">
    <div class="card">
        <h1>✏️ Add a New Note</h1>

        <!-- Show error if fields were empty -->
        <?php if ($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Note creation form -->
        <form method="POST" action="add_note.php">
            <label for="title">Title</label>
            <input type="text" id="title" name="title"
                   placeholder="Give your note a title..."
                   value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>"
                   required>

            <label for="content">Content</label>
            <textarea id="content" name="content"
                      placeholder="Write your note here..."
                      required><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : ''; ?></textarea>

            <div class="buttons">
                <a href="dashboard.php" class="cancel-btn">Cancel</a>
                <button type="submit">Save Note</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
