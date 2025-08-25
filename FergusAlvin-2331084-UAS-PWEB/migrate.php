<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "crud_customer";

$mysqli = new mysqli($host, $user, $pass);
if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}

$mysqli->query("CREATE DATABASE IF NOT EXISTS `$db` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

$mysqli->select_db($db);

$mysqli->query("DROP TABLE IF EXISTS customers");
$mysqli->query("
    CREATE TABLE customers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        age INT,
        city VARCHAR(100),
        gender ENUM('Male','Female'),
        hobbies VARCHAR(255)
    )
");

$seed = [
    ['Budi', 'budi@example.com', 17, 'Batam', 'Male', 'Reading,Gaming'],
    ['Eve', 'eve@example.com', 19, 'Jakarta', 'Female', 'Sports,Hiking'],
    ['Alex', 'alex@example.com', 23, 'Surabaya', 'Male', 'Coding,Hiking']
];

$stmt = $mysqli->prepare("INSERT INTO customers (name,email,age,city,gender,hobbies) VALUES (?,?,?,?,?,?)");
foreach ($seed as $s) {
    $stmt->bind_param("ssisss", $s[0], $s[1], $s[2], $s[3], $s[4], $s[5]);
    $stmt->execute();
}
echo "Migration & Seed complete!";