<?php
require __DIR__.'/db.php';
require_login();

$reference = $_POST['reference'] ?? '';
$booking_id = (int)($_POST['booking_id'] ?? 0);

if (!$reference || !$booking_id) {
    http_response_code(400);
    exit('Invalid request.');
}

// Call Paystack API to verify
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . rawurlencode($reference),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer sk_test_1f37647f9852df26be59f981bc10a13cd6582af2", // Replace with your secret test key
        "Content-Type: application/json",
    ],
]);
$response = curl_exec($curl);
$err = curl_error($curl);
curl_close($curl);

if ($err) {
    exit("cURL Error: $err");
}

$data = json_decode($response, true);
if (!$data || !$data['status']) {
    exit("Invalid response from Paystack.");
}

// Check if successful
if ($data['data']['status'] === 'success') {
    // Update payment status
    $uid = current_user()['id'];
    $stmt = $mysqli->prepare("UPDATE bookings SET payment_status='paid' WHERE id=? AND user_id=?");
    $stmt->bind_param('ii', $booking_id, $uid);
    $stmt->execute();

    echo "Payment successful. Page will reload...";
} else {
    echo "Payment not successful.";
}
