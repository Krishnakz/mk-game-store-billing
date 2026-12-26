<?php
// Local XAMPP defaults. Set environment variables when using a separate database.
$servername = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : '';
$dbname = getenv('DB_NAME') ?: 'mkgamesstore';
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    http_response_code(503);
    exit('Database connection unavailable. Check the local configuration.');
}
$conn->set_charset('utf8mb4');
?>