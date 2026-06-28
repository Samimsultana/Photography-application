<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$event_type = $_POST['event_type'];
$event_date = $_POST['event_date'];
$message = $_POST['message'];

$sql = "INSERT INTO booking (name, email, phone, event_type, event_date, message)
        VALUES ('$name', '$email', '$phone', '$event_type', '$event_date', '$message')";

if ($conn->query($sql) === TRUE) {
    echo "Booking Successful!";
} else {
    echo "Error: " . $conn->error;
}
$to = "yourgmail@gmail.com";
$subject = "New Booking Received";
$body = "New booking from $name\nEmail: $email\nPhone: $phone\nDate: $event_date\nPackage: $package\nMessage: $message";

mail($to, $subject, $body);


$conn->close();
?>
