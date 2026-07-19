<?php
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $movie = isset($_GET['movieName']) ? mysqli_real_escape_string($conn, $_GET['movieName']) : '';
    $theatre = isset($_GET['theatreName']) ? mysqli_real_escape_string($conn, $_GET['theatreName']) : '';
    $date = isset($_GET['bookingDate']) ? mysqli_real_escape_string($conn, $_GET['bookingDate']) : '';
    $time = isset($_GET['showTime']) ? mysqli_real_escape_string($conn, $_GET['showTime']) : '';

    $exclude_id = isset($_GET['exclude_id']) ? mysqli_real_escape_string($conn, $_GET['exclude_id']) : '';

    if (empty($movie) || empty($theatre) || empty($date) || empty($time)) {
        echo json_encode(["status" => "error", "message" => "Missing required parameters"]);
        exit;
    }

    $sql = "SELECT seat_number FROM bookings WHERE movie_name='$movie' AND theatre_name='$theatre' AND booking_date='$date' AND show_time='$time'";
    if (!empty($exclude_id)) {
        $sql .= " AND booking_id != '$exclude_id'";
    }

    $result = mysqli_query($conn, $sql);
    $booked_seats = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $booked_seats[] = $row['seat_number'];
        }
        echo json_encode(["status" => "success", "data" => $booked_seats]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
}
?>
