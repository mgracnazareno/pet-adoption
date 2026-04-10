<?php
include 'config.php';
function getConnection() {
    $conn = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME, DB_PORT);
    if ($conn->connect_error){
        die('Connection failed ' . $conn->connect_error);
    }
    return $conn;
}