<?php $title="Payment Receipt"; require __DIR__.'/partials/header.php'; require_login(); require __DIR__.'/db.php';
$booking_id=(int)($_GET['booking_id']??0); $uid=current_user()['id'];
$stmt=$mysqli->prepare("
  SELECT b.id, b.payment_status, s.name AS service, s.price, b.booking_date, b.booking_time, p.reference, p.created_at
  FROM bookings b 
  LEFT JOIN services s ON s.id=b.service_id
  LEFT JOIN payments p ON p.booking_id=b.id
  WHERE b.id=? AND b.user_id=?
  ORDER BY p.id DESC LIMIT 1
"); $stmt->bind_param('ii',$booking_id,$uid); $stmt->execute(); $res=$stmt->get_result(); $r=$res->fetch_assoc();
if(!$r){ echo '<div class="alert alert-danger">Receipt not available.</div>'; require __DIR__.'/partials/footer.php'; exit; }
?>
<h3>Receipt</h3>
<div class="card"><div class="card-body">
  <p><strong>Reference:</strong> <?= e($r['reference'] ?? 'N/A') ?></p>
  <p><strong>Service:</strong> <?= e($r['service']) ?></p>
  <p><strong>Amount:</strong> ₦<?= number_format((float)$r['price'],2) ?></p>
  <p><strong>Date:</strong> <?= e($r['created_at'] ?? $r['booking_date']) ?></p>
  <p><strong>Status:</strong> <?= e($r['payment_status']==='paid'?'Paid':'Unpaid') ?></p>
  <a class="btn btn-outline-secondary" href="my_bookings.php">Back to My Bookings</a>
</div></div>
<?php require __DIR__.'/partials/footer.php'; ?>
