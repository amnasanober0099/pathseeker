<?php
// Start the session if it's not already started.
// This is crucial for handling user logins.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set your local timezone for accurate date/time functions.
// As your location is Turbat, Pakistan, 'Asia/Karachi' is the correct timezone.
date_default_timezone_set('Asia/Karachi');

// --- DATABASE CREDENTIALS ---
// Use constants for security and convenience.
// ** IMPORTANT: Replace these with your actual database details. **
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');        // Your MySQL username (default for XAMPP is 'root')
define('DB_PASSWORD', '');            // Your MySQL password (default for XAMPP is empty)
define('DB_NAME', 'db_pathseeker');   // The database name from our schema

// --- ESTABLISH CONNECTION ---
// Create a new mysqli object to connect to the database.
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// --- CHECK CONNECTION ---
// Check if the connection was successful.
if ($conn->connect_error) {
    // If connection fails, stop the script immediately and show an error.
    die("Connection Failed: " . $conn->connect_error);
}

// Set the character set to utf8mb4. This is important for supporting
// a wide range of characters and languages.
$conn->set_charset("utf8mb4");
?>