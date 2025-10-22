<?php $title="New Booking"; require __DIR__.'/partials/header.php'; require __DIR__.'/db.php'; ?>
<?php if(!is_logged_in()): ?><div class="alert alert-info">Please <a href="login.php">log in</a> or <a href="register.php">create an account</a> to book.</div><?php endif; ?>
<form method="post" action="booking_process.php" class="row g-3">
  <?php csrf_field(); ?>
  <div class="col-md-6">
    <label class="form-label">Service</label>
    <select class="form-select" name="service_id" required>
      <option value="">-- Choose --</option>
      <?php $res=$mysqli->query("SELECT id,name,price FROM services ORDER BY name ASC");
      while($s=$res->fetch_assoc()): ?>
        <option value="<?= (int)$s['id'] ?>" <?= isset($_GET['service_id']) && (int)$_GET['service_id']===(int)$s['id']?'selected':'' ?>>
          <?= e($s['name']) ?> (₦<?= number_format((float)$s['price'],2) ?>)
        </option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-3"><label class="form-label">Date</label><input type="date" name="booking_date" class="form-control" required></div>
  <div class="col-md-3"><label class="form-label">Start Time</label><input type="time" name="booking_time" class="form-control" required></div>
  <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3" placeholder="Style preferences, location, etc."></textarea></div>
  <div class="col-12"><button class="btn btn-primary" <?= !is_logged_in()?'disabled':'' ?>>Submit Booking</button></div>
</form>
<?php require __DIR__.'/partials/footer.php'; ?>
