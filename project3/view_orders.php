<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

$email = $_SESSION['email'];

$sql = "SELECT * FROM orders WHERE email='$email'";
$result = $conn->query($sql);

echo "<h2>Your Orders</h2>";
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "Full Name: " . $row["fullname"] . " - Menu: " . $row["menu"] . " - Date: " . $row["date"] . "<br>";
    }
} else {
    echo "No orders found.";
}

echo "<br><a href='logout.php'>Logout</a>";

$conn->close();
?>