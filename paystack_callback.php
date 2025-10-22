<?php
require __DIR__.'/config.php';
require __DIR__.'/db.php';
require_login();

$booking_id = (int)($_GET['booking_id'] ?? 0);
$reference = $_GET['reference'] ?? '';
$uid = current_user()['id'];

if (!$booking_id || !$reference) {
    die("Invalid callback.");
}

// Verify transaction with Paystack
$ch = curl_init("https://api.paystack.co/transaction/verify/".$reference);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer '.PAYSTACK_SECRET_KEY
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$result = curl_exec($ch);
curl_close($ch);

$response = json_decode($result, true);

if ($response && $response['status'] && $response['data']['status'] === 'success') {
    $amountPaid = $response['data']['amount'] / 100; // convert kobo to naira
    
    // ✅ Update booking
    $stmt = $mysqli->prepare("UPDATE bookings SET payment_status='paid' WHERE id=? AND user_id=? LIMIT 1");
    $stmt->bind_param('ii', $booking_id, $uid);
    $stmt->execute();

    // ✅ Insert into payments
    $stmt = $mysqli->prepare("INSERT INTO payments (booking_id, user_id, amount, provider, reference, status) 
                              VALUES (?,?,?,?,?,?)");
    $provider = 'PAYSTACK';
    $status = 'success';
    $stmt->bind_param('iidsss', $booking_id, $uid, $amountPaid, $provider, $reference, $status);
    $stmt->execute();

    echo "<h3>✅ Payment Successful via Paystack!</h3>";
    echo "<p>Reference: " . htmlspecialchars($reference) . "</p>";
    echo "<p><a href='receipt.php?booking_id=$booking_id'>Download Receipt</a></p>";

} else {
    echo "<h3>❌ Payment Failed</h3>";
    if ($response && isset($response['message'])) {
        echo "<p>" . htmlspecialchars($response['message']) . "</p>";
    }
}
