<?php
/*
 * common.php
 * Shared header/footer functions for NerdieLuv.
 * Included by all pages to avoid redundancy.
 */

function pageHeader($title) { ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>NerdieLuv - <?= htmlspecialchars($title) ?></title>
        <meta charset="utf-8" />
        <link rel="stylesheet" href="nerdieluv.css" />
    </head>

    <body>
        <div id="bannerarea">
            <h1>
                <img src="images/nerdluv.png" alt="NerdieLuv logo" width="300" />
            </h1>
        </div>
<?php } ?>


<?php
function pageFooter() { ?>

        <div id="footer">
            <p>
                This page is for single nerds to meet and date each other! Type in your personal information and wait for the nerdly luv to begin! Thank you for using our site.      
            </p>
            <p>
                Results and page (C) 2024 NerdieLuv Inc.
            </p>
        </div>

         <p>
            <a href="index.php"> 🔙 Back to front page</a>
        </p>

        <div id="w3c">
            <a href="https://validator.w3.org/">
                <img src="images/w3c-html.png" alt="Valid HTML5" />
            </a>
            <a href="https://jigsaw.w3.org/css-validator/">
                <img src="images/w3c-css.png" alt="Valid CSS" />
            </a>
        </div>

    </body>
    </html>
<?php } ?>
