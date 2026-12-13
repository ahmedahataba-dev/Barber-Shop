<?php
include("db.php");

function sendResponse($success, $title, $message, $statusCode = 200)
{
    http_response_code($statusCode);

    $requestedWith = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
    $acceptHeader = $_SERVER['HTTP_ACCEPT'] ?? '';

    if (strtolower($requestedWith) === 'xmlhttprequest' || str_contains($acceptHeader, 'application/json')) {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => $success,
            'title' => $title,
            'message' => $message
        ]);
        return;
    }

    $icon = $success ? '✓' : '!';
    $accent = $success ? '#28a745' : '#dc3545';
    $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');

    header('Content-Type: text/html; charset=UTF-8');
    echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>{$safeTitle}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 20px; background: #f4f6f8; font-family: Arial, sans-serif; color: #1f2937; }
        .card { width: min(440px, 100%); background: #fff; border-radius: 16px; padding: 36px 28px; text-align: center; box-shadow: 0 12px 35px rgba(0,0,0,.12); }
        .icon { width: 72px; height: 72px; margin: 0 auto 18px; display: grid; place-items: center; border-radius: 50%; background: {$accent}; color: #fff; font-size: 38px; font-weight: bold; }
        h1 { margin: 0 0 10px; font-size: 24px; }
        p { margin: 0 0 24px; line-height: 1.6; color: #4b5563; }
        button { border: 0; border-radius: 8px; padding: 12px 22px; background: #111827; color: #fff; cursor: pointer; font-weight: bold; }
        button:hover { background: #374151; }
    </style>
</head>
<body>
    <main class='card' role='alert' aria-live='polite'>
        <div class='icon'>{$icon}</div>
        <h1>{$safeTitle}</h1>
        <p>{$safeMessage}</p>
        <button type='button' onclick='window.history.back()'>Back</button>
    </main>
</body>
</html>";
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Invalid Request', 'Please submit the reservation form.', 405);
    mysqli_close($conn);
    exit;
}

$haircut = trim($_POST['haircut'] ?? 'None');
$beard = trim($_POST['beard'] ?? 'None');
$services = "Haircut: $haircut | Beard: $beard";
$barber = trim($_POST['barber'] ?? '');
$res_date = trim($_POST['res_date'] ?? '');
$res_time = trim($_POST['res_time'] ?? '');
$total_price = filter_var($_POST['total_price'] ?? 0, FILTER_VALIDATE_FLOAT);

if ($total_price === false) {
    $total_price = 0;
}

if ($barber === '' || $res_date === '' || $res_time === '') {
    sendResponse(false, 'Missing Information', 'Barber name and reservation date/time are required.', 400);
    mysqli_close($conn);
    exit;
}

$sql = "SELECT 1 FROM reservations WHERE barber = ? AND res_date = ? AND res_time = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    sendResponse(false, 'Booking Unavailable', 'We could not process your request. Please try again.', 500);
    mysqli_close($conn);
    exit;
}

$stmt->bind_param('sss', $barber, $res_date, $res_time);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    sendResponse(false, 'Time Slot Already Booked', 'Please choose another barber or reservation time.', 409);
    mysqli_close($conn);
    exit;
}

$stmt->close();

$insert_query = "INSERT INTO reservations (barber, res_date, res_time, services, total_price)
                 VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($insert_query);

if (!$stmt) {
    sendResponse(false, 'Booking Unavailable', 'We could not process your request. Please try again.', 500);
    mysqli_close($conn);
    exit;
}

$stmt->bind_param('ssssd', $barber, $res_date, $res_time, $services, $total_price);

if ($stmt->execute()) {
    $stmt->close();
    sendResponse(true, 'Reservation Confirmed', 'Your appointment was booked successfully. We look forward to seeing you!');
} else {
    $stmt->close();
    sendResponse(false, 'Booking Failed', 'The reservation could not be saved. Please try again.', 500);
}

mysqli_close($conn);
?>