<?php $title="Admin Login"; require __DIR__.'/../partials/header.php'; ?>
<div class="row justify-content-center"><div class="col-md-5">
  <div class="card"><div class="card-body">
    <h5 class="card-title mb-3">Admin Login</h5>
    <form method="post" action="../login_process.php">
      <?php csrf_field(); ?>
      <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
      <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
      <button class="btn btn-primary w-100">Sign in</button>
    </form>
  </div></div>
</div></div>
<?php require __DIR__.'/../partials/footer.php'; ?>
