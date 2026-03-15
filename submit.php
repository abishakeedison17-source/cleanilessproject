<?php
$conn = new mysqli("localhost", "root", "", "hygiene_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$location = $_GET['location'];

$sql = "INSERT INTO hygiene_records (location, scan_time) 
        VALUES ('$location', NOW())";

if ($conn->query($sql) === TRUE) {
    echo "Scan Recorded Successfully!";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>