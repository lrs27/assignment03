<?php
/*
 * matches-submit.php
 * Shows all matches for a given user.
 */

include("common.php");

// Helper function to show an error and stop
function showError($msg) {
    pageHeader("Error");
    echo "<p class='error'>$msg</p>";
    pageFooter();
    exit();
}

// Read name from GET
$name = trim($_GET["name"]);

// Validate name (must not be blank)
if (!preg_match("/^.+$/", $name)) {
    showError("Name cannot be blank.");
}

// Load all users
$lines = file("singles.txt", FILE_IGNORE_NEW_LINES);

// Find the current user's record
$user = null;

foreach ($lines as $line) {
    $parts = array_map('trim', explode(",", $line));
    if ($parts[0] === $name) {
        $user = $parts;
        break;
    }
}

// If user not found → error
if ($user === null) {
    showError("User '$name' does not exist in our records.");
}

// Extract user info safely
list($u_name, $u_gender, $u_age, $u_type, $u_os, $u_min, $u_max) = $user;

?>

<?= pageHeader("Matches for $name") ?>

<h1>Matches for <?= htmlspecialchars($name) ?></h1>

<?php
// Loop through all other users
foreach ($lines as $line) {
    $parts = array_map('trim', explode(",", $line));

    // Skip the user themselves
    if ($parts[0] === $name) continue;

    list($name2, $gender2, $age2, $type2, $os2, $min2, $max2) = $parts;

    // Rule 1: Opposite gender
    if ($gender2 === $u_gender) continue;

    // Rule 2: Age compatibility
    if ($age2 < $u_min || $age2 > $u_max) continue;
    if ($u_age < $min2 || $u_age > $max2) continue;

    // Rule 3: Same OS
    if ($os2 !== $u_os) continue;

    // Rule 4: Personality match (same index)
    $match = false;
    for ($i = 0; $i < 4; $i++) {
        if ($u_type[$i] === $type2[$i]) {
            $match = true;
            break;
        }
    }
    if (!$match) continue;
?>

    <div class="match">
        <p>
            <img src="images/user.png" alt="user" />
            <?= htmlspecialchars($name2) ?>
        </p>

        <ul>
            <li><strong>gender:</strong> <?= $gender2 ?></li>
            <li><strong>age:</strong> <?= $age2 ?></li>
            <li><strong>type:</strong> <?= $type2 ?></li>
            <li><strong>OS:</strong> <?= $os2 ?></li>
        </ul>
    </div>

<?php
}
?>

<?= pageFooter() ?>
