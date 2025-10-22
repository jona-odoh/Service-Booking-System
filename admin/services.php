<?php $title="Manage Services"; require __DIR__ . '/../partials/header.php'; require_once __DIR__ . '/../functions.php'; require_admin(); require __DIR__ . '/../db.php';
if($_SERVER['REQUEST_METHOD']==='POST'){ verify_csrf(); $id=(int)($_POST['id']??0); $name=trim($_POST['name']??''); $price=(float)($_POST['price']??0); $desc=trim($_POST['description']??'');
  if($id){ $stmt=$mysqli->prepare("UPDATE services SET name=?,description=?,price=? WHERE id=?"); $stmt->bind_param("ssdi",$name,$desc,$price,$id); $stmt->execute(); set_flash('success','Service updated'); }
  else { $stmt=$mysqli->prepare("INSERT INTO services(name,description,price) VALUES(?,?,?)"); $stmt->bind_param("ssd",$name,$desc,$price); $stmt->execute(); set_flash('success','Service added'); }
  header('Location: services.php'); exit;
}
if(isset($_GET['delete'])){ $id=(int)$_GET['delete']; $mysqli->query("DELETE FROM services WHERE id=".$id); set_flash('success','Service deleted'); header('Location: services.php'); exit; }
$edit=null; if(isset($_GET['edit'])){ $id=(int)$_GET['edit']; $edit=$mysqli->query("SELECT * FROM services WHERE id=".$id)->fetch_assoc(); }
?>
<h3 class="mb-3">Services</h3>
<div class="row">
  <div class="col-md-6"><div class="card"><div class="card-body">
    <h6 class="card-title"><?= $edit?'Edit':'Add' ?> Service</h6>
    <form method="post">
      <?php csrf_field(); ?><input type="hidden" name="id" value="<?= (int)($edit['id']??0) ?>">
      <div class="mb-2"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($edit['name']??'') ?>" required></div>
      <div class="mb-2"><label class="form-label">Price (₦)</label><input class="form-control" type="number" step="0.01" name="price" value="<?= e($edit['price']??'') ?>" required></div>
      <div class="mb-2"><label class="form-label">Description</label><textarea class="form-control" name="description"><?= e($edit['description']??'') ?></textarea></div>
      <button class="btn btn-primary"><?= $edit?'Update':'Add' ?></button> <?php if($edit): ?><a class="btn btn-outline-secondary" href="services.php">Cancel</a><?php endif; ?>
    </form>
  </div></div></div>
  <div class="col-md-6"><div class="card"><div class="card-body">
    <h6 class="card-title">All Services</h6>
    <table class="table table-sm"><thead><tr><th>Name</th><th>Price</th><th></th></tr></thead><tbody>
      <?php $res=$mysqli->query("SELECT * FROM services ORDER BY name ASC"); while($s=$res->fetch_assoc()): ?>
      <tr><td><?= e($s['name']) ?></td><td>₦<?= number_format((float)$s['price'],2) ?></td>
        <td class="text-end">
          <a class="btn btn-sm btn-outline-primary" href="services.php?edit=<?= (int)$s['id'] ?>">Edit</a>
          <a class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete service?')" href="services.php?delete=<?= (int)$s['id'] ?>">Delete</a>
        </td></tr>
      <?php endwhile; ?>
    </tbody></table>
  </div></div></div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
