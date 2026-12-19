<?php
// Database connection constants, read from the environment so no
// credentials are committed to the repository.
// Set DB_HOST, DB_USER and DB_PASSWORD in the server environment
// (see config/constants.php.example).
if (!defined('HOST')) {
    define('HOST', getenv('DB_HOST') ?: 'localhost');
}
if (!defined('USER')) {
    define('USER', getenv('DB_USER') ?: 'root');
}
if (!defined('PASSWORD')) {
    define('PASSWORD', getenv('DB_PASSWORD') ?: '');
}
