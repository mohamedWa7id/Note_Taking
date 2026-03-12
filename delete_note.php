<?php
// Start the session to check if the user is logged in
session_start();

// If not logged in, send to login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$currentUser = $_SESSION['username'];

// Only accept POST requests (the delete button submits a form via POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Get the note ID sent from the form
    $noteId = trim($_POST['note_id']);

    // Load all notes from notes.json
    $notes = json_decode(file_get_contents('notes.json'), true);

    // Build a new list that excludes the deleted note
    // IMPORTANT: We also check that the note belongs to the current user
    // This prevents a user from deleting someone else's note!
    $updatedNotes = array_filter($notes, function($note) use ($noteId, $currentUser) {
        // Keep the note if it does NOT match the ID, OR if it belongs to someone else
        return !($note['id'] === $noteId && $note['username'] === $currentUser);
    });

    // Save the updated list back to notes.json
    // array_values() resets the array keys so JSON stays clean
    file_put_contents('notes.json', json_encode(array_values($updatedNotes), JSON_PRETTY_PRINT));
}

// Always redirect back to the dashboard when done
header("Location: dashboard.php");
exit();
?>
