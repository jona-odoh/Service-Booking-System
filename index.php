<?php $title="Welcome"; require __DIR__.'/partials/header.php'; require __DIR__.'/db.php'; ?>
<div class="p-4 p-md-5 mb-4 text-bg-dark rounded-3">
  <div class="container">
    <h1 class="display-6">Hazard Studio, Lokoja</h1>
    <p class="lead">Book photoshoots and make-up sessions with ease.</p>
    <a href="book.php" class="btn btn-primary btn-lg">Book Now</a>
  </div>
</div>
<h3 class="mb-3">Popular Services</h3>
<div class="row">
<?php $res=$mysqli->query("SELECT id,name,description,price FROM services ORDER BY id DESC LIMIT 6");
while($s=$res->fetch_assoc()): ?>
  <div class="col-md-4 mb-3"><div class="card h-100">
    <div class="card-body">
      <h5 class="card-title"><?= e($s['name']) ?></h5>
      <p><?= e($s['description']) ?></p>
    </div>
    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
      <span class="card-service-price">₦<?= number_format((float)$s['price'],2) ?></span>
      <a class="btn btn-sm btn-success" href="book.php?service_id=<?= (int)$s['id'] ?>">Book</a>
    </div>
  </div></div>
<?php endwhile; ?>
</div>
<?php require __DIR__.'/partials/footer.php'; ?>
