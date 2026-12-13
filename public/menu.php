<?php
declare(strict_types=1);
session_start(); require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/auth.php'; require_once __DIR__.'/../includes/csrf.php'; requireLogin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verifyCsrf(); $name=trim($_POST['name']??''); $price=filter_var($_POST['price']??null,FILTER_VALIDATE_FLOAT); $stock=filter_var($_POST['stock']??null,FILTER_VALIDATE_INT); $category=(int)($_POST['category_id']??0);
 if ($name!=='' && $price!==false && $price>=0 && $stock!==false && $stock>=0) {
  $stmt=$pdo->prepare('INSERT INTO products(category_id,name,description,price,stock_quantity) VALUES(?,?,?,?,?)');
  $stmt->execute([$category?:null,$name,trim($_POST['description']??''),$price,$stock]); $_SESSION['flash']=['message'=>'Menu item added.','type'=>'success'];
 } else $_SESSION['flash']=['message'=>'Enter a valid name, price and stock quantity.','type'=>'danger'];
 header('Location: menu.php'); exit;
}
require_once __DIR__.'/../includes/layout.php'; $pageTitle='Menu management'; $active='menu';
$products=$pdo->query('SELECT p.*,c.name category FROM products p LEFT JOIN categories c ON c.id=p.category_id WHERE p.is_active=1 ORDER BY p.name')->fetchAll();
$categories=$pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll();
?>
<div class="section-heading"><div><span class="eyebrow">PRODUCT CATALOG</span><h2>What’s on the menu</h2></div></div>
<div class="row g-4"><div class="col-lg-7"><div class="table-card table-responsive"><table class="table align-middle"><thead><tr><th>ITEM</th><th>CATEGORY</th><th>PRICE</th><th>STOCK</th></tr></thead><tbody><?php foreach($products as $p): ?><tr><td><strong><?= e($p['name']) ?></strong><div class="small muted"><?= e($p['description']) ?></div></td><td><?= e($p['category']??'Uncategorised') ?></td><td><?= money($p['price']) ?></td><td><?= (int)$p['stock_quantity'] ?></td></tr><?php endforeach; ?></tbody></table></div></div>
<div class="col-lg-5"><div class="form-card"><h3>Add menu item</h3><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><label class="form-label">Item name</label><input class="form-control mb-3" name="name" required><label class="form-label">Description</label><textarea class="form-control mb-3" name="description" rows="2"></textarea><label class="form-label">Category</label><select class="form-select mb-3" name="category_id"><option value="0">No category</option><?php foreach($categories as $c): ?><option value="<?= (int)$c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select><div class="row"><div class="col"><label class="form-label">Price (₹)</label><input class="form-control mb-3" type="number" min="0" step=".01" name="price" required></div><div class="col"><label class="form-label">Initial stock</label><input class="form-control mb-3" type="number" min="0" name="stock" required></div></div><button class="btn btn-coffee w-100">Add item</button></form></div></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
