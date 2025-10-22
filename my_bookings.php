<?php $title="My Bookings"; require __DIR__.'/partials/header.php'; require_login(); require __DIR__.'/db.php'; ?>
<h3 class="mb-3">My Bookings</h3>
<table class="table table-striped table-hover align-middle">
  <thead><tr><th>Service</th><th>Date</th><th>Time</th><th>Status</th><th>Payment</th><th>Action</th></tr></thead>
  <tbody>
  <?php
  $uid=current_user()['id'];
  $stmt=$mysqli->prepare("
    SELECT b.id, s.name AS service, b.booking_date, b.booking_time, b.status, b.payment_status
    FROM bookings b LEFT JOIN services s ON s.id=b.service_id
    WHERE b.user_id=? ORDER BY b.booking_date DESC, b.booking_time DESC
  "); $stmt->bind_param('i',$uid); $stmt->execute(); $res=$stmt->get_result();
  while($row=$res->fetch_assoc()): ?>
    <tr>
      <td><?= e($row['service']) ?></td>
      <td><?= e($row['booking_date']) ?></td>
      <td><?= e(substr($row['booking_time'],0,5)) ?></td>
      <td><span class="badge bg-secondary"><?= e(ucfirst($row['status'])) ?></span></td>
      <td>
        <?php if ($row['payment_status']==='paid'): ?>
          <span class="badge bg-success">Paid</span>
        <?php else: ?>
          <span class="badge bg-warning text-dark">Unpaid</span>
        <?php endif; ?>
      </td>
      <td>
        <?php if ($row['payment_status']!=='paid'): ?>
          <a class="btn btn-sm btn-success" href="pay.php?booking_id=<?= (int)$row['id'] ?>">Pay Now</a>
        <?php else: ?>
          <a class="btn btn-sm btn-outline-secondary" href="receipt.php?booking_id=<?= (int)$row['id'] ?>">Receipt</a>
        <?php endif; ?>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require __DIR__.'/partials/footer.php'; ?>
