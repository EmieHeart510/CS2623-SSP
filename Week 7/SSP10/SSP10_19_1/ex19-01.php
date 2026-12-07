<?php
session_start();
/*
    CS2623 - Server-Side Programming
    SSP10: Exercise 19-01
    Author: Taylor, Ashley

    Description:
        Validates user input using regular expressions
        and PHP filter functions.

*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitizing user input
    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    $email = filter_input(INPUT_POST, "email", FILTER_SANITIZE_EMAIL);
    $phone = filter_input(INPUT_POST, "phone", FILTER_SANITIZE_SPECIAL_CHARS);
    $zip = filter_input(INPUT_POST, "zip", FILTER_SANITIZE_SPECIAL_CHARS);
    $url = filter_input(INPUT_POST, "url", FILTER_SANITIZE_URL);

    // Providing empty string if no values are submitted
    $username = ($username === NULL) ? "" : $username;
    $email = ($email === NULL) ? "" : $email;
    $phone = ($phone === NULL) ? "" : $phone;
    $zip = ($zip === NULL) ? "" : $zip;
    $url = ($url === NULL) ? "" : $url;

    // Initializing the validation errors array
    $errors = array();

    // Validating username
    if (strlen($username) > 20 || !preg_match('/^[a-zA-Z0-9]{3,20}$/', $username)) {
        $errors[] = "ERROR: Username must be 3-20 letters and digits only!";
    }

    //Validating email address
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "ERROR: Invalid email address! Must be in the format: user@example.com";
    }

    // Validating phone number
    if (strlen($phone) > 20 || !preg_match('/^(\(\d{3}\)|\d{3})[-.]?\d{3}[-.]?\d{4}$/', $phone)) {
        $errors["phone"] = "ERROR: Invalid phone number! Must be in the format: (123) 456-7890 or 123-456-7890 or 123.456.7890";
    }

    //Validating zip code
    if (!preg_match("/^\d{5}(-\d{4})?$/", $zip)) {
        $errors["zip"] = "ERROR: Invalid zip code! Must be in the format: 12345 or 12345-6789";
    }

    // Validating URL
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        $errors["url"] = "ERROR: Invalid URL! (Needs to include https://)";
    }

    if (empty($errors)) {

        // All validation checks passed
        $success = true;

    } else {

        // At least one of the validation checks failed
        $success = false;
    }

    $_SESSION["errors"] = $errors;
    $_SESSION["success"] = $success;

    if ($success === true) {
        $_SESSION["submitted_values"] = array(
                "username" => $username,
                "email" => $email,
                "phone" => $phone,
                "zip" => $zip,
                "url" => $url
        );
    }

    // Redirecting after form submission to prevent resubmission.
    header("Location: " . $_SERVER["PHP_SELF"]);
    exit;
}

// Retrieving validation results after redirect
$errors = isset($_SESSION["errors"]) ? $_SESSION["errors"] : array();
$success = isset($_SESSION["success"]) ? $_SESSION["success"] : false;

$submitted_values = isset($_SESSION["submitted_values"])
        ? $_SESSION["submitted_values"]
        : array();

// Clearing session data so refreshing again won't repeat the results
unset($_SESSION["errors"]);
unset($_SESSION["success"]);
unset($_SESSION["submitted_values"]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="Taylor, Ashley">
    <meta name="description" content="CS2623 Server-Side Programming - SSP10 Exercise 19-01 Regular Expressions and Validation">
    <meta name="keywords" content="PHP, server-side, CS2623, OCCC, regular expressions, validation">
    <title>CS2623 SSP10: Exercise 19-01</title>
    <link rel="stylesheet" href="../../../Week%201/SSP01/main.css">
    <link rel="stylesheet" href="CSS/RegexStyles.css">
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
            <h1>Regular Expressions & Validation</h1>
        </header>

        <h2>This exercise validates user input.</h2>
        <h2>It uses regular expressions and PHP filter functions.</h2>
        <h2>It checks usernames, emails, phone numbers, ZIP codes, and URLs.</h2>

        <form method="POST" action="ex19-01.php">

            <label for="username">Username:</label>
            <input type="text" id="username" name="username">

            <br>
            <br>

            <label for="email">Email:</label>
            <input type="text" id="email" name="email">

            <br>
            <br>

            <label for="phone">Phone Number:</label>
            <input type="text" id="phone" name="phone">

            <br>
            <br>

            <label for="zip">Zip Code:</label>
            <input type="text" id="zip" name="zip">

            <br>
            <br>

            <label for="url">Website URL:</label>
            <input type="text" id="url" name="url">

            <br>
            <br>

            <button type="submit">Validate Information</button>

        </form>

        <?php

        if (isset($errors) && !empty($errors)) {

            echo "<div class='error'>";

            echo "<h3>Please correct the following errors:</h3>";

            foreach ($errors as $field => $message) {

                echo "<p>" . htmlspecialchars($message, ENT_QUOTES, 'UTF-8') . "</p>";

            }

            echo "</div>";
        }

        ?>

        <?php
        if (isset($success) && $success === true) {
        ?>

        <h2 class="validation-success">Validation Successful!</h2>

        <p class="validation-success">
            All submitted information has passed validation.
        </p>

        <table class="validation-results">
            <tr>
                <th>Field</th>
                <th>Submitted Value</th>
            </tr>

            <tr>
                <td>Username</td>
                <td><?php echo htmlspecialchars($submitted_values["username"], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>

            <tr>
                <td>Email</td>
                <td><?php echo htmlspecialchars($submitted_values["email"], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>

            <tr>
                <td>Phone Number</td>
                <td><?php echo htmlspecialchars($submitted_values["phone"], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>

            <tr>
                <td>Zip Code</td>
                <td><?php echo htmlspecialchars($submitted_values["zip"], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>

            <tr>
                <td>Website URL</td>
                <td><?php echo htmlspecialchars($submitted_values["url"], ENT_QUOTES, 'UTF-8'); ?></td>
            </tr>

        </table>

        <?php
        }
        ?>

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