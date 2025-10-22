<?php
require __DIR__.'/config.php';
require __DIR__.'/db.php';
require_login();

$booking_id = (int)($_POST['booking_id'] ?? 0);
$uid = current_user()['id'];

$stmt = $mysqli->prepare("SELECT price FROM bookings WHERE id=? AND user_id=? AND payment_status='unpaid' LIMIT 1");
$stmt->bind_param('ii',$booking_id,$uid);
$stmt->execute();
$res = $stmt->get_result();
$b = $res->fetch_assoc();

if(!$b){
    die("Invalid booking or already paid.");
}

$amount = $b['price'] * 100; // in kobo
$email = current_user()['email'];

$data = [
    'email' => $email,
    'amount' => $amount,
    'callback_url' => APP_URL . "/paystack_callback.php?booking_id=".$booking_id
];

$ch = curl_init('https://api.paystack.co/transaction/initialize');
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer '.PAYSTACK_SECRET_KEY,
    'Content-Type: application/json'
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$result = curl_exec($ch);
curl_close($ch);

$response = json_decode($result, true);

if($response && $response['status']){
    header('Location: '.$response['data']['authorization_url']);
    exit;
}else{
    echo "Error initializing Paystack payment.";
    echo "<pre>"; print_r($response); echo "</pre>";
}
