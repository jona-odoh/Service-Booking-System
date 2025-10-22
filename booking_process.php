<?php require __DIR__.'/db.php'; require __DIR__.'/functions.php'; require_login(); verify_csrf();
$user_id=current_user()['id']; $service_id=(int)($_POST['service_id']??0); $date=$_POST['booking_date']??''; $time=$_POST['booking_time']??''; $notes=trim($_POST['notes']??'');
if(!$service_id||!$date||!$time){ set_flash('error','All fields are required'); header('Location: book.php'); exit; }

$end_time = date('H:i:s', strtotime($time) + 3600);
$stmt=$mysqli->prepare("SELECT id FROM bookings WHERE booking_date=? AND NOT (TIME(booking_time) >= ? OR TIME(ADDTIME(booking_time,'01:00:00')) <= ?) AND status IN('pending','approved')");
$stmt->bind_param("sss",$date,$end_time,$time); $stmt->execute(); $stmt->store_result();
if($stmt->num_rows>0){ set_flash('error','Selected time slot is not available'); header('Location: book.php'); exit; }

$stmt=$mysqli->prepare("INSERT INTO bookings(user_id,service_id,booking_date,booking_time,status,notes,payment_status) VALUES(?,?,?,?,'pending',?,'unpaid')");
$stmt->bind_param("iisss",$user_id,$service_id,$date,$time,$notes); $stmt->execute();
set_flash('success','Booking submitted! You can pay now or later from My Bookings.'); header('Location: my_bookings.php'); exit;
