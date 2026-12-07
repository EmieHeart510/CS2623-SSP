<?php
/*
 * index.php
 * CS2623 - Server-Side Programming
 * Week 7 - SSP10
 * Author: Taylor, Ashley
 * Purpose: Landing page for the SSP10 exercises.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Taylor, Ashley">
    <meta name="description" content="CS2623 Server-Side Programming - SSP10">
    <meta name="keywords" content="PHP, server-side, CS2623, OCCC, validation, error handling">
    <title>CS2623 SSP10: Taylor</title>
    <link rel="stylesheet" href="../../Week%201/SSP01/main.css">
</head>
<body>

<?php
require_once __DIR__ . '/../../Week 1/SSP02/PHP/include_header.php';
require_once __DIR__ . '/../../Week 1/SSP02/PHP/include_topNav.php';
?>

<div id="wrapper">
    <?php
    require_once __DIR__ . '/../../Week 1/SSP02/PHP/include_leftNav.php';
    ?>

    <main>
        <header>
            <h1>
                SSP10 Exercises
            </h1>
        </header>

        <p>For assignment SSP10, I practiced using regular expressions and PHP validation functions to check user input.</p>

        <p>I also learned about error handling, exceptions, and managing errors when working with PHP applications.</p>

        &ensp;

        <h2><u>Please select an exercise below:</u></h2>

        <div class="exercise-links">
            <a href="SSP10_19_1/ex19-01.php" class="exercise-button">
                <h3>Exercise 19-01: Regular Expressions & Validation</h3>
            </a>

            <a href="SSP10_20_1/ex20-01.php" class="exercise-button">
                <h3>Exercise 20-01: Error Handling & Exceptions</h3>
            </a>
        </div>
    </main>
</div>

<?php
require_once __DIR__ . '/../../Week 1/SSP02/PHP/include_footer.php';
?>
</body>
</html>
