<?php
/*
 * matches.php
 * Form for returning users to view their matches.
 */

include("common.php");
?>

<?= pageHeader("Returning User") ?>

<form action="matches-submit.php" method="get">
    <fieldset>
        <legend>Returning User:</legend>

        <strong>Name:</strong>
        <input type="text" name="name" size="16" maxlength="16" required />

        <br />

        <input type="submit" value="View My Matches" />
    </fieldset>
</form>

<?= pageFooter() ?>
