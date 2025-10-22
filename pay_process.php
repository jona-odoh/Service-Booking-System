<?php require __DIR__.'/db.php'; require __DIR__.'/functions.php'; require_login(); verify_csrf();
$booking_id=(int)($_POST['booking_id']??0); $uid=current_user()['id'];
// Fake gateway success every time; capture a "transaction ref"
$txref = 'FAKE-' . strtoupper(bin2hex(random_bytes(4)));
// Mark booking paid + store payments row
$stmt=$mysqli->prepare("INSERT INTO payments(booking_id,user_id,amount,provider,reference,status) SELECT b.id, b.user_id, s.price, 'FAKEGATE', ?, 'success' FROM bookings b LEFT JOIN services s ON s.id=b.service_id WHERE b.id=? AND b.user_id=?");
$stmt->bind_param('sii',$txref,$booking_id,$uid); $stmt->execute();
$mysqli->query("UPDATE bookings SET payment_status='paid' WHERE id=".$booking_id." AND user_id=".$uid);
set_flash('success','Payment successful! Reference: '.$txref); header('Location: receipt.php?booking_id='.$booking_id); exit;
