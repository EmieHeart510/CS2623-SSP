# SSP10 PHP Validation and Error Handling

## Accepted

AI suggested using PHP filter functions and regular expressions to validate form input — accepted.
I used filter_input(), filter_var(), and preg_match() to validate usernames, email addresses, phone numbers, ZIP codes, and URLs in Exercise 19-01.

AI suggested using try/catch/finally for file handling — accepted.
I used exception handling to detect file errors, display a user-friendly message, and close the file with fclose() in the finally block.

AI suggested using PHP sessions to preserve submitted form values after redirecting — accepted.
I used $_SESSION to store validation errors, success messages, and submitted values so the results would display after the form redirected.

AI suggested using htmlspecialchars() when displaying submitted values — accepted.
I used it to safely display user input and help prevent HTML or script injection.

## Rejected

AI suggested using newer PHP features that are not supported by the school's server — rejected.
I kept the code compatible with PHP 5.5.12 so the exercises would run on OCCC's Apollo server.

AI suggested accepting URLs without a protocol — rejected.
I kept the URL validation requiring a complete URL with https:// so users would submit properly formatted website addresses.

## Improved

I adjusted the database configuration to support both my local XAMPP environment and the Apollo server.

I also corrected the database username capitalization and redacted the database credentials in config.php before committing the project to GitHub.
