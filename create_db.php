<?php
$mysqli = new mysqli('127.0.0.1', 'root', '', '');
if ($mysqli->connect_error) {
    die('Connect Error: ' . $mysqli->connect_error);
}
if ($mysqli->query('CREATE DATABASE IF NOT EXISTS workia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci')) {
    echo "Database created successfully\n";
} else {
    echo "Error creating database: " . $mysqli->error . "\n";
}
$mysqli->close();
?>
