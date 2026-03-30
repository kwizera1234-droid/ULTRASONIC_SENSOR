<?php
$conn = mysqli_connect("localhost", "root", "", "our_works");

if (!$conn) { die("Connection failed: " . mysqli_connect_error()); }

$json_data = file_get_contents("php://input");
$data = json_decode($json_data, true);

// Hano ubu dushaka 'distance' gusa
if (isset($data['distance'])) {
    $dist = $data['distance'];
    $sql = "INSERT INTO ultrasonic_data (distance) VALUES ('$dist')";

    if (mysqli_query($conn, $sql)) {
        echo "Distance yageze muri Database!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Nta data yabonetse!";
}
mysqli_close($conn);
?>