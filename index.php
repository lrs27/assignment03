<?php
/*
 * index.php
 * Front page for NerdieLuv.
 */

include("common.php");
?>

<?= pageHeader("Welcome") ?>

<h1>Welcome!</h1>

<ul class="menu">
    <li><span class="icon">💖</span> <a href="signup.php">Sign up for a new account</a></li>
    <li><span class="icon">🔍</span> <a href="matches.php">Check your matches</a></li>
</ul>


<?= pageFooter() ?>
