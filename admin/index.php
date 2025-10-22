<?php $title="Admin Dashboard"; require __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../functions.php'; require_admin(); require __DIR__ . '/../db.php'; ?>
<h3 class="mb-3">Dashboard</h3>
<div class="row g-3">
  <div class="col-md-3"><div class="card text-bg-light"><div class="card-body d-flex justify-content-between"><span>Total Services</span><strong><?php echo (int)$mysqli->query("SELECT COUNT(*) c FROM services")->fetch_assoc()['c']; ?></strong></div></div></div>
  <div class="col-md-3"><div class="card text-bg-light"><div class="card-body d-flex justify-content-between"><span>Total Bookings</span><strong><?php echo (int)$mysqli->query("SELECT COUNT(*) c FROM bookings")->fetch_assoc()['c']; ?></strong></div></div></div>
  <div class="col-md-3"><div class="card text-bg-light"><div class="card-body d-flex justify-content-between"><span>Paid</span><strong><?php echo (int)$mysqli->query("SELECT COUNT(*) c FROM bookings WHERE payment_status='paid'")->fetch_assoc()['c']; ?></strong></div></div></div>
  <div class="col-md-3"><div class="card text-bg-light"><div class="card-body d-flex justify-content-between"><span>Unpaid</span><strong><?php echo (int)$mysqli->query("SELECT COUNT(*) c FROM bookings WHERE payment_status='unpaid'")->fetch_assoc()['c']; ?></strong></div></div></div>
</div>
<div class="mt-4 d-flex gap-2">
  <a class="btn btn-outline-primary btn-sm" href="services.php">Manage Services</a>
  <a class="btn btn-outline-primary btn-sm" href="bookings.php">Manage Bookings</a>
  <a class="btn btn-outline-primary btn-sm" href="payments.php">Payments</a>
  <a class="btn btn-outline-secondary btn-sm" href="../logout.php">Logout</a>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
