<?php
// Start the session so we can access and destroy it
session_start();

// Destroy the session — this logs the user out
session_destroy();

// Send the user back to the login page
header("Location: login.php");
exit();
?>
