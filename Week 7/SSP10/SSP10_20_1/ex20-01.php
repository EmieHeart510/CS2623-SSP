<?php
/*
    CS2623 - Server-Side Programming
    SSP10: Exercise 20-01
    Author: Taylor, Ashley

    Description:
        Demonstrates PHP error handling and exceptions
        using MySQLi, file handling, and custom exceptions.
*/

class DatabaseException extends RuntimeException {

    public function __construct($message, $code = 0, Exception $previous = null) {
        parent::__construct($message, $code, $previous);
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Taylor, Ashley">
    <meta name="description" content="CS2623 Server-Side Programming - SSP10 Exercise 20-01 Error Handling and Exceptions">
    <meta name="keywords" content="PHP, server-side, CS2623, OCCC, error handling, exceptions">
    <title>CS2623 SSP10: Exercise 20-01</title>
    <link rel="stylesheet" href="../../../Week%201/SSP01/main.css">
    <link rel="stylesheet" href="CSS/ErrorHandlingStyles.css">
</head>
<body>

<?php
require_once __DIR__ . "/../../../Week 1/SSP02/PHP/include_header.php";
require_once __DIR__ . "/../Nav/include_topNav.php";
?>

<div id="wrapper">

    <?php
    require_once __DIR__ . "/../Nav/include_leftNav.php";
    ?>

    <main>
        <header>
            <h1>Error Handling & Exceptions</h1>
        </header>

        <h2>This exercise demonstrates PHP error and exception handling.</h2>
        <h2>It covers database connections, file reading, and custom exceptions.</h2>
        <h2>It also shows how to handle errors and display user-friendly messages.</h2>

        <div class="results-wrapper">
        <?php

        // MySQLi Database Connection
        require_once __DIR__ . '/PHP/config.php';

        if ($_SERVER['HTTP_HOST'] == 'localhost') {
            $db = mysqli_connect('localhost', 'root', '', 'ssp10_ex20-1');
        } else {
            $db = @mysqli_connect('localhost', $username, $password, $dbname);
        }

        if (!$db) {
            error_log("Database connection failed: " . mysqli_connect_error());
            echo "<p class='database-error'>A database error occurred. Please try again.</p>";
        } else {
            mysqli_set_charset($db, 'utf8mb4');

            $result = mysqli_query($db, "SELECT id, name FROM test_records");

            if ($result) {
                echo "<p class='database-success'>Database connection successful!</p>";
                echo "<h2>Database Records:</h2>";

                if (mysqli_num_rows($result) > 0) {
                    echo "<table>";
                    echo "<tr><th>ID</th><th>Name</th></tr>";

                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "<td>" . htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . "</td>";
                        echo "</tr>";
                    }

                    echo "</table>";
                } else {
                    echo "<p>No records found.</p>";
                }

                mysqli_free_result($result);
            } else {
                error_log("Database query failed: " . mysqli_error($db));
                echo "<p class='database-error'>A database error occurred. Please try again.</p>";
            }

            mysqli_close($db);
        }

        // File reading with exception handling
        $handle = NULL;

        try {

            // Opening the sample file
            $handle = @fopen(__DIR__ . "/sample.txt", "r");

            // Checking if the file was opened successfully
            if ($handle === false) {
                throw new RuntimeException("ERROR! File cannot be opened.");
            }

            // Reading the file contents
            $contents =  stream_get_contents($handle);

            if ($contents === false) {
                throw new RuntimeException("ERROR! Unable to read file.");
            }

            echo "<h2>File Reading Results:</h2>";
            echo "<p>" . htmlspecialchars($contents, ENT_QUOTES, 'UTF-8') . "</p>";

        } catch (RuntimeException $e) {

            // Logging the actual error instead of displaying it
            error_log("File reading error: " . $e->getMessage());

            echo "<p>The requested resource is temporarily unavailable.</p>";

        } finally {

            if (is_resource($handle)) {
                fclose($handle);
            }
        }

        ?>

        <?php
        // Display current date and time using Apollo's timezone
        $now = new DateTime("now", new DateTimeZone("America/Chicago"));

        echo "<h2>Current Date and Time</h2>";
        echo "<p>" . htmlspecialchars(
                $now->format("Y-m-d H:i:s T"),
                ENT_QUOTES,
                "UTF-8"
            ) . "</p>";
        ?>

        <?php
        // Demonstrating a custom exception
        try {

            // Simulating a database-related problem
            throw new DatabaseException("The requested database operation could not be completed.");

        } catch (DatabaseException $e) {

            // Logging the actual exception message
            error_log("Custom database exception: " . $e->getMessage());

            echo "<h2>Custom Exception Results</h2>";
            echo "<p>A database operation could not be completed.</p>";
        }
        ?>

        </div>


        <div>
            <h3>
                <a href="../index.php">&lt;&lt;&lt; Back to SSP10 Landing Page</a>
            </h3>
        </div>
    </main>
</div>

<?php
require_once __DIR__ . "/../../../Week 1/SSP02/PHP/include_footer.php";
?>
</body>
</html>
