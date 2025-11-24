<?php

$connection = new mysqli("localhost", "root", "", "zam_foundation");

if ($connection->connect_error) {
    die("Database Connection Failed: " . $connection->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$sql = "INSERT INTO contact_messages (name, email, message)
        VALUES ('$name', '$email', '$message')";

if ($connection->query($sql)) {
    echo "<h2>Message Sent Successfully!</h2>";
    echo "<p>Thank you for contacting us.</p>";
} else {
    echo "Error: " . $connection->error;
}

?>
