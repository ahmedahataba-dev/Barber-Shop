<?php
include("db.php");
header('Content-Type: application/json');

$barber = $_GET['barber'] ?? '';
$res_date = $_GET['res_date'] ?? '';

if (empty($barber) || empty($res_date)) {
    echo json_encode([]);
    exit();
}

$sql = "SELECT res_time FROM reservations WHERE barber = ? AND res_date = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $barber, $res_date);
$stmt->execute();
$result = $stmt->get_result();

$booked = [];
while ($row = $result->fetch_assoc()) {
    $booked[] = $row['res_time'];
}

echo json_encode($booked);
$stmt->close();
mysqli_close($conn);
?>