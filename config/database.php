<?php

function getDbConnection() {
    $servername = "localhost";
    $username = "root"; // Thay bằng username của bạn
    $password = "";     // Thay bằng password của bạn
    $dbname = "shopping_cart_db"; // Thay bằng tên database của bạn

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

?>