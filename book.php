<?php
include 'db.php';

$name = $_POST['name'];
$movie = $_POST['movie'];
$seat = $_POST['seat'];

$sql = "INSERT INTO bookings (customer_name, movie_title, seat_number)
VALUES ('$name','$movie','$seat')";

$conn->query($sql);
?>