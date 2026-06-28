<?php
include '../db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h2>Booking Requests</h2>

<table>
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Date</th>
    <th>Package</th>
    <th>Message</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM bookings ORDER BY id DESC");

while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['phone']}</td>
            <td>{$row['event_date']}</td>
            <td>{$row['package']}</td>
            <td>{$row['message']}</td>
          </tr>";
}
?>

</table>

<h2>Contact Messages</h2>

<table border="1" cellpadding="10">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Message</th>
</tr>

<?php
$result2 = $conn->query("SELECT * FROM contact_messages");

while($row = $result2->fetch_assoc()) {
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['message']}</td>
          </tr>";
}
?>

</table>


</body>
</html>
