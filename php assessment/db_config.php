<?php
// db_config.php - update these credentials to match your local environment.
function db_connect() {
    $dbhost = 'localhost';
    $dbuser = 'root';
    $dbpass = '';
    $dbname = 'core_php_assessment';
    $mysqli = new mysqli($dbhost, $dbuser, $dbpass, $dbname);
    if($mysqli->connect_errno) {
        error_log('DB connect error: ' . $mysqli->connect_error);
        die('Database connection failed. Check db_config.php');
    }
    // ensure utf8mb4
    $mysqli->set_charset('utf8mb4');
    return $mysqli;
}
