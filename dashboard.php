<?php
// Start the session so we can check if the user is logged in
session_start();

// If the user is NOT logged in, redirect to the login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Get the logged-in username from the session
$currentUser = $_SESSION['username'];

// Load all notes from notes.json
$allNotes = json_decode(file_get_contents('notes.json'), true);

// Filter: only keep notes that belong to the current user
$myNotes = array_filter($allNotes, function($note) use ($currentUser) {
    return $note['username'] === $currentUser;
});
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Notes – NoteKeeper</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Georgia', serif;
            background: #f5f0e8;
            min-height: 100vh;
        }

        /* Top navigation bar */
        .navbar {
            background: #3d2b1f;
            color: #f5f0e8;
            padding: 0 32px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar .logo { font-size: 20px; font-weight: bold; letter-spacing: -0.5px; }

        .navbar .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
            font-size: 14px;
        }

        .navbar .user-name { color: #c9b99a; }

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

        /* Main content area */
        .container {
            max-width: 720px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .page-title {
            font-size: 24px;
            color: #3d2b1f;
            margin-bottom: 6px;
        }

        .page-subtitle {
            color: #8a7260;
            font-size: 14px;
            margin-bottom: 28px;
        }

        /* "Add Note" button */
        .add-btn {
            display: inline-block;
            background: #3d2b1f;
            color: #f5f0e8;
            text-decoration: none;
            padding: 10px 22px;
            border-radius: 3px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 28px;
            transition: background 0.2s;
        }

        .add-btn:hover { background: #5c3d2e; }

        /* Empty state message */
        .empty {
            background: #fffdf7;
            border: 2px dashed #d4c9a8;
            border-radius: 4px;
            padding: 40px;
            text-align: center;
            color: #8a7260;
            font-size: 15px;
        }

        /* Each note card */
        .note-card {
            background: #fffdf7;
            border: 1.5px solid #d4c9a8;
            border-radius: 4px;
            padding: 20px 24px;
            margin-bottom: 16px;
            box-shadow: 2px 2px 0 #e5dcc5;
            position: relative;
        }

        .note-card .note-title {
            font-size: 18px;
            font-weight: bold;
            color: #3d2b1f;
            margin-bottom: 8px;
        }

        .note-card .note-body {
            font-size: 14px;
            color: #5c4a38;
            line-height: 1.7;
            white-space: pre-wrap; /* Preserve line breaks */
            margin-bottom: 14px;
        }

        .note-card .note-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .note-card .note-date {
            font-size: 12px;
            color: #a08870;
        }

        /* Delete button */
        .delete-btn {
            background: none;
            border: 1px solid #c9a0a0;
            color: #8b3030;
            padding: 5px 12px;
            border-radius: 3px;
            font-size: 12px;
            cursor: pointer;
            font-family: inherit;
            transition: background 0.2s, color 0.2s;
        }

        .delete-btn:hover {
            background: #8b3030;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- Navigation bar -->
<nav class="navbar">
    <div class="logo">📓 NoteKeeper</div>
    <div class="nav-right">
        <span class="user-name">👤 <?php echo htmlspecialchars($currentUser); ?></span>
        <a href="logout.php">Log Out</a>
    </div>
</nav>

<!-- Main content -->
<div class="container">
    <h1 class="page-title">My Notes</h1>
    <p class="page-subtitle">
        <?php echo count($myNotes); ?> note<?php echo count($myNotes) !== 1 ? 's' : ''; ?> saved
    </p>

    <!-- Button to go to the Add Note page -->
    <a href="add_note.php" class="add-btn">+ Add New Note</a>

    <!-- Show notes or an empty message -->
    <?php if (empty($myNotes)): ?>
        <div class="empty">
            <p>You have no notes yet.</p>
            <p style="margin-top:8px; font-size:13px;">Click "Add New Note" to create your first one!</p>
        </div>
    <?php else: ?>
        <!-- Loop through and display each note -->
        <?php foreach ($myNotes as $note): ?>
            <div class="note-card">
                <!-- htmlspecialchars() prevents XSS attacks by escaping HTML characters -->
                <div class="note-title"><?php echo htmlspecialchars($note['title']); ?></div>
                <div class="note-body"><?php echo htmlspecialchars($note['content']); ?></div>
                <div class="note-footer">
                    <span class="note-date">📅 <?php echo htmlspecialchars($note['date']); ?></span>

                    <!-- Delete form: sends the note ID to delete_note.php -->
                    <form method="POST" action="delete_note.php"
                          onsubmit="return confirm('Delete this note?');">
                        <input type="hidden" name="note_id" value="<?php echo htmlspecialchars($note['id']); ?>">
                        <button type="submit" class="delete-btn">🗑 Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
