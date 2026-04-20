<?php
include 'db.php';

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$location = $_POST['location'];
$message = $_POST['message'];

$sql = "INSERT INTO contacts (fullname, email, phone, location, message) VALUES ('$fullname', '$email', '$phone', '$location', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "Message sent successfully. <a href='index.php'>Go back</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>