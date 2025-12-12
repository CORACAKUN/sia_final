<?php

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'rfidas_attendance_db';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed (Local): " . $conn->connect_error);
}
