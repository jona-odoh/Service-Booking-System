<?php 
$title="Make Payment"; 
require __DIR__.'/partials/header.php'; 
require_login(); 
require __DIR__.'/db.php';

$booking_id = (int)($_GET['booking_id'] ?? 0);
$stmt = $mysqli->prepare("
  SELECT b.id, b.payment_status, s.name AS service, s.price, b.booking_date, b.booking_time
  FROM bookings b 
  LEFT JOIN services s ON s.id=b.service_id
  WHERE b.id=? AND b.user_id=? LIMIT 1
"); 
$uid = current_user()['id']; 
$stmt->bind_param('ii',$booking_id,$uid); 
$stmt->execute(); 
$res = $stmt->get_result(); 
$b = $res->fetch_assoc();

if(!$b){ 
  echo '<div class="alert alert-danger">Booking not found.</div>'; 
  require __DIR__.'/partials/footer.php'; 
  exit; 
}
?>
<h3 class="mb-3">Pay for Booking #<?= (int)$b['id'] ?></h3>
<div class="card"><div class="card-body">
  <p><strong>Service:</strong> <?= e($b['service']) ?></p>
  <p><strong>Date & Time:</strong> <?= e($b['booking_date']) ?> @ <?= e(substr($b['booking_time'],0,5)) ?></p>
  <p><strong>Amount:</strong> ₦<?= number_format((float)$b['price'],2) ?></p>

  <?php if ($b['payment_status']==='paid'): ?>
    <div class="alert alert-success">Already paid.</div>
    <a class="btn btn-outline-secondary" href="receipt.php?booking_id=<?= (int)$b['id'] ?>">Download Receipt</a>

  <?php else: ?>
    <div class="row">
      <!-- FakePay Form -->
      <div class="col-md-6">
        <h5>Pay with FakePay</h5>
        <form method="post" action="pay_process.php">
          <?php csrf_field(); ?>
          <input type="hidden" name="booking_id" value="<?= (int)$b['id'] ?>">
          <input type="hidden" name="method" value="fakepay">
          <div class="mb-3"><label class="form-label">Card Number</label><input class="form-control" name="card" placeholder="4111 1111 1111 1111" required></div>
          <div class="row">
            <div class="col-md-6 mb-3"><label class="form-label">Expiry</label><input class="form-control" name="exp" placeholder="12/30" required></div>
            <div class="col-md-6 mb-3"><label class="form-label">CVV</label><input class="form-control" name="cvv" placeholder="123" required></div>
          </div>
          <button class="btn btn-success w-100">FakePay ₦<?= number_format((float)$b['price'],2) ?></button>
        </form>
      </div>

      <!-- Paystack Button -->
      <div class="col-md-6">
        <h5>Pay with Paystack</h5>
        <button class="btn btn-primary w-100" onclick="payWithPaystack()">Paystack ₦<?= number_format((float)$b['price'],2) ?></button>
      </div>
    </div>
  <?php endif; ?>
</div></div>

<script src="https://js.paystack.co/v1/inline.js"></script>
<script>
function payWithPaystack(){
    var handler = PaystackPop.setup({
        key: "pk_test_c6bce5ba2d299ccae4eaf964ca74dcee313c5301", // from config.php
        email: "<?= e(current_user()['email']) ?>",
        amount: <?= (int)($b['price']*100) ?>, // kobo
        currency: "NGN",
        ref: "BOOKING<?= (int)$b['id'] ?>_" + Math.floor((Math.random() * 1000000000) + 1),
        callback: function(response){
            // Send to server for verification
            fetch("paystack_verify.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: "reference=" + response.reference + "&booking_id=<?= (int)$b['id'] ?>"
            }).then(res => res.text()).then(data => {
                alert(data);
                window.location.reload();
            });
        },
        onClose: function(){
            alert('Transaction cancelled.');
        }
    });
    handler.openIframe();
}
</script>

<?php require __DIR__.'/partials/footer.php'; ?>
