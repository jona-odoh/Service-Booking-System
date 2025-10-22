<?php $title="Register"; require __DIR__.'/partials/header.php'; ?>
<div class="row justify-content-center"><div class="col-md-6">
  <div class="card"><div class="card-body">
    <h5 class="card-title mb-3">Create Account</h5>
    <form method="post" action="register_process.php">
      <?php csrf_field(); ?>
      <div class="mb-3"><label class="form-label">Full Name</label><input class="form-control" name="name" required></div>
      <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
      <div class="mb-3"><label class="form-label">Phone</label><input class="form-control" name="phone"></div>
      <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
      <button class="btn btn-primary w-100">Create Account</button>
    </form>
  </div></div>
</div></div>
<?php require __DIR__.'/partials/footer.php'; ?>
