<?php $title="Payments"; require __DIR__ . '/../partials/header.php'; require __DIR__ . '/../functions.php'; require_admin(); require __DIR__ . '/../db.php'; ?>
<h3 class="mb-3">Payments</h3>
<table class="table table-striped table-hover align-middle">
  <thead><tr><th>Reference</th><th>Customer</th><th>Service</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
  <tbody>
  <?php $q="SELECT p.reference,u.name customer,s.name service,p.amount,p.status,p.created_at FROM payments p LEFT JOIN users u ON u.id=p.user_id LEFT JOIN bookings b ON b.id=p.booking_id LEFT JOIN services s ON s.id=b.service_id ORDER BY p.id DESC";
  $res=$mysqli->query($q); while($row=$res->fetch_assoc()): ?>
    <tr>
      <td><?= e($row['reference']) ?></td>
      <td><?= e($row['customer']) ?></td>
      <td><?= e($row['service']) ?></td>
      <td>₦<?= number_format((float)$row['amount'],2) ?></td>
      <td><?= e(ucfirst($row['status'])) ?></td>
      <td><?= e($row['created_at']) ?></td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require __DIR__ . '/../partials/footer.php'; ?>
