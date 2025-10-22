<?php $title="Manage Bookings"; require __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../functions.php'; require_admin(); require __DIR__ . '/../db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ verify_csrf(); $id=(int)($_POST['id']??0); $status=$_POST['status']??'pending';
  $stmt=$mysqli->prepare("UPDATE bookings SET status=? WHERE id=?"); $stmt->bind_param("si",$status,$id); $stmt->execute(); set_flash('success','Booking updated'); header('Location: bookings.php'); exit;
}
?>
<h3 class="mb-3">Bookings</h3>
<table class="table table-striped table-hover align-middle">
  <thead><tr><th>Client</th><th>Service</th><th>Date</th><th>Time</th><th>Status</th><th>Payment</th><th>Action</th></tr></thead>
  <tbody>
  <?php $q="SELECT b.id,u.name customer,s.name service,b.booking_date,b.booking_time,b.status,b.payment_status FROM bookings b LEFT JOIN users u ON u.id=b.user_id LEFT JOIN services s ON s.id=b.service_id ORDER BY b.booking_date DESC,b.booking_time DESC";
  $res=$mysqli->query($q); while($row=$res->fetch_assoc()): ?>
    <tr>
      <td><?= e($row['customer']) ?></td>
      <td><?= e($row['service']) ?></td>
      <td><?= e($row['booking_date']) ?></td>
      <td><?= e(substr($row['booking_time'],0,5)) ?></td>
      <td><span class="badge bg-secondary"><?= e(ucfirst($row['status'])) ?></span></td>
      <td>
        <?php if ($row['payment_status']==='paid'): ?><span class="badge bg-success">Paid</span>
        <?php else: ?><span class="badge bg-warning text-dark">Unpaid</span><?php endif; ?>
      </td>
      <td>
        <form method="post" class="d-flex gap-2"><?php csrf_field(); ?>
          <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
          <select name="status" class="form-select form-select-sm">
            <?php foreach(['pending','approved','rejected'] as $s): ?><option value="<?= $s ?>" <?= $row['status']===$s?'selected':'' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
          </select>
          <button class="btn btn-sm btn-primary">Save</button>
        </form>
      </td>
    </tr>
  <?php endwhile; ?>
  </tbody>
</table>
<?php require __DIR__ . '/../partials/footer.php'; ?>
