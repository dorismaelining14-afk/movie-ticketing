<?php
include 'db.php';

$movie = $_GET['movie']; // get selected movie

$stmt = $conn->prepare("SELECT seat_number FROM bookings WHERE movie_title = ?");
$stmt->bind_param("s", $movie);
$stmt->execute();

$result = $stmt->get_result();

$seats = [];

while($row = $result->fetch_assoc()){
    $seats[] = $row['seat_number'];
}

echo json_encode($seats);
?>