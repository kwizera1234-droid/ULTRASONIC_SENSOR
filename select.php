<?php
header('Content-Type: application/json');
$conn = mysqli_connect("localhost", "root", "", "our_works");

if (!$conn) {
    die(json_encode(["error" => "Connection failed"]));
}

// Soma amakuru muri ultrasonic_data
$sql = "SELECT * FROM ultrasonic_data ORDER BY id DESC LIMIT 10";
$result = mysqli_query($conn, $sql);

$rows = array();
if ($result) {
    while($r = mysqli_fetch_assoc($result)) {
        $r['distance'] = (float)$r['distance'];
        $rows[] = $r;
    }
}

echo json_encode($rows);
mysqli_close($conn);
?>