<?php $title="Services"; require __DIR__.'/partials/header.php'; require __DIR__.'/db.php'; ?>
<h3 class="mb-3">Our Services</h3>
<div class="row">
<?php $res=$mysqli->query("SELECT id,name,description,price FROM services ORDER BY name ASC");
while($s=$res->fetch_assoc()): ?>
  <div class="col-md-4 mb-3"><div class="card h-100">
    <div class="card-body">
      <h5 class="card-title"><?= e($s['name']) ?></h5>
      <p><?= e($s['description']) ?></p>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
      <strong>₦<?= number_format((float)$s['price'],2) ?></strong>
      <a class="btn btn-sm btn-success" href="book.php?service_id=<?= (int)$s['id'] ?>">Book</a>
    </div>
  </div></div>
<?php endwhile; ?>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
