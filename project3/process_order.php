<?php
include 'db.php';

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$menu = $_POST['menu'];
$address = $_POST['address'];
$date = $_POST['date'];

$sql = "INSERT INTO orders (fullname, email, phone, menu, address, date) VALUES ('$fullname', '$email', '$phone', '$menu', '$address', '$date')";

if ($conn->query($sql) === TRUE) {
    echo "Order placed successfully. <a href='index.php'>Go back</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>