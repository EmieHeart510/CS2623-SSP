
<?php

// Database configuration

if (strpos($_SERVER['HTTP_HOST'], 'localhost') === 0) {

    // Local XAMPP database settings
    $host = 'localhost';
    $dbname = 'ssp10_ex20-1';
    $username = 'root';
    $password = '';

} else {

    // Apollo database settings
    $host = '[removed for security]';
    $dbname = '[removed for security]';
    $username = '[removed for security]';
    $password = '[removed for security]';

}