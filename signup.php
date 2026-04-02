<?php
/* 
 * signup.php
 * NerdieLuv — New User Signup Form
 * Shows a form for creating a new dating profile.
 * Shared header/footer come from common.php.
 */

include("common.php");
?>

<?= pageHeader("New User Signup") ?>

<form action="signup-submit.php" method="post">
    <fieldset>
        <legend>New User Signup:</legend>

        <strong>Name:</strong>
        <input type="text" name="name" size="16" maxlength="16" required />

        <br />

        <strong>Gender:</strong>
        <label><input type="radio" name="gender" value="M" /> Male</label>
        <label><input type="radio" name="gender" value="F" checked /> Female</label>

        <br />

        <strong>Age:</strong>
        <input type="text" name="age" size="6" maxlength="2" required />

        <br />

        <strong>Personality type:</strong>
        <input type="text" name="type" size="6" maxlength="4" required />
        <a href="http://www.humanmetrics.com/cgi-win/JTypes2.asp">(Don't know your type?)</a>

        <br />

        <strong>Favorite OS:</strong>
        <select name="os">
            <option>Windows</option>
            <option>Mac OS X</option>
            <option>Linux</option>
        </select>

        <br />

        <strong>Seeking age:</strong>
        <input type="text" name="min" size="6" maxlength="2" placeholder="min" />
        to
        <input type="text" name="max" size="6" maxlength="2" placeholder="max" />

        <br />

        <input type="submit" value="Sign Up" />
    </fieldset>
</form>

<?= pageFooter() ?>
