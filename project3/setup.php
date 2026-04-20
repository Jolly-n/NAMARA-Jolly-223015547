<?php
include 'db.php';

$sql = "CREATE TABLE IF NOT EXISTS orders (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
fullname VARCHAR(30) NOT NULL,
email VARCHAR(50),
phone VARCHAR(15),
menu VARCHAR(50),
address TEXT,
date DATE
)";

if ($conn->query($sql) === TRUE) {
    echo "Table orders created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS contacts (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
fullname VARCHAR(30) NOT NULL,
email VARCHAR(50),
phone VARCHAR(15),
location VARCHAR(50),
message TEXT
)";

if ($conn->query($sql) === TRUE) {
    echo "Table contacts created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS users (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
email VARCHAR(50),
password VARCHAR(50)
)";

if ($conn->query($sql) === TRUE) {
    echo "Table users created successfully<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sql = "INSERT INTO users (email, password) VALUES ('user@example.com', 'password'), ('admin@hotel.com', 'admin123')";

if ($conn->query($sql) === TRUE) {
    echo "Users inserted successfully<br>";
} else {
    echo "Error inserting users: " . $conn->error . "<br>";
}

$conn->close();
?>