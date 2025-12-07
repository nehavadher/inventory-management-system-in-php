<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/db.php';
require_login();

$pdo = get_pdo_connection();

$countCategories = (int)$pdo->query('SELECT COUNT(*) FROM categories')->fetchColumn();
$countItems = (int)$pdo->query('SELECT COUNT(*) FROM items')->fetchColumn();

include __DIR__ . '/includes/header.php';
?>
<div class="row g-4">
  <div class="col-md-6">
    <div class="card text-bg-primary">
      <div class="card-body">
        <h5 class="card-title">Categories</h5>
        <p class="card-text display-6"><?php echo $countCategories; ?></p>
        <a class="btn btn-light" href="<?php echo BASE_URL; ?>/categories/index.php">Manage Categories</a>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card text-bg-success">
      <div class="card-body">
        <h5 class="card-title">Items</h5>
        <p class="card-text display-6"><?php echo $countItems; ?></p>
        <a class="btn btn-light" href="<?php echo BASE_URL; ?>/items/index.php">Manage Items</a>
      </div>
    </div>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>


