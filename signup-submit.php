<?php
/*
 * signup-submit.php
 * Processes new user signup and appends data to singles.txt.
 * Shows a confirmation page after saving the user.
 */

include("common.php");

// Helper function to show an error and stop
function showError($msg) {
    pageHeader("Error");
    echo "<p class='error'>$msg</p>";
    pageFooter();
    exit();
}

// Read POST data
$name = trim($_POST["name"]);
$gender = $_POST["gender"];
$age = $_POST["age"];
$type = strtoupper($_POST["type"]);
$os = $_POST["os"];
$min = $_POST["min"];
$max = $_POST["max"];

// -----------------------------
// VALIDATION SECTION
// -----------------------------

// Name must not be blank
if (!preg_match("/^.+$/", $name)) {
    showError("Name cannot be blank.");
}

// Gender must be M or F
if (!preg_match("/^[MF]$/", $gender)) {
    showError("Invalid gender.");
}

// Age must be 0–99
if (!preg_match("/^[0-9]{1,2}$/", $age)) {
    showError("Invalid age. Must be 0–99.");
}

// Personality type must match Keirsey pattern
if (!preg_match("/^[IE][NS][FT][JP]$/", $type)) {
    showError("Invalid personality type.");
}

// OS must be one of the allowed values
if (!preg_match("/^(Windows|Mac|Linux)$/", $os)) {
    showError("Invalid operating system.");
}

// Seeking min/max must be valid integers 0–99
if (!preg_match("/^[0-9]{1,2}$/", $min) ||
    !preg_match("/^[0-9]{1,2}$/", $max)) {
    showError("Seeking ages must be 0–99.");
}

// Min must be <= max
if ($min > $max) {
    showError("Minimum seeking age cannot be greater than maximum.");
}

// Load existing users
$lines = file("singles.txt", FILE_IGNORE_NEW_LINES);

// Check if user already exists
foreach ($lines as $line) {
    $parts = explode(",", $line);
    if ($parts[0] === $name) {
        showError("This user already exists.");
    }
}

// -----------------------------
// SAVE USER
// -----------------------------

$line = $name . "," . $gender . "," . $age . "," . $type . "," . $os . "," . $min . "," . $max . "\n";
file_put_contents("singles.txt", $line, FILE_APPEND);

?>

<?= pageHeader("Thank You!") ?>

<h1>Thank you!</h1>

<p>
    Welcome to NerdLuv, <?= htmlspecialchars($name) ?>!
</p>

<p>
    Now <a href="matches.php">log in to see your matches!</a>
</p>

<?= pageFooter() ?>
