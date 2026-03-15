<?php
$conn = mysqli_connect("localhost","root","","cleanliness_db");

$ward = $_POST['ward_id'];
$complaint = $_POST['complaint'];
$status = $_POST['status'];

$sql = "INSERT INTO complaints (ward_id, complaint, status)
VALUES ('$ward','$complaint','$status')";

mysqli_query($conn,$sql);

echo "Complaint Submitted Successfully";
?>