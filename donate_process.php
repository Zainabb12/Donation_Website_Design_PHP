<?php

$connection = new mysqli("localhost", "root", "", "zam_foundation");

if ($connection->connect_error) {
    die("Connection Failed: " . $connection->connect_error);
}

$first = $_POST['first_name'];
$last = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$amount = $_POST['donation_amount'];
$type = $_POST['donation_type'];
$message = $_POST['message'];
$payment = $_POST['payment_method'];

$sql = "INSERT INTO donations (first_name, last_name, email, phone, donation_amount, donation_type, message, payment_method)
        VALUES ('$first', '$last', '$email', '$phone', '$amount', '$type', '$message', '$payment')";

if ($connection->query($sql)) {
    echo "<h1>Thank you! Donation Saved Successfully.</h1>";
} else {
    echo "Error: " . $connection->error;
}

?>
