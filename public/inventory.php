<?php
declare(strict_types=1);
session_start(); require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/auth.php'; require_once __DIR__.'/../includes/csrf.php'; requireLogin();
if($_SERVER['REQUEST_METHOD']==='POST') { verifyCsrf(); $id=(int)($_POST['id']??0); $qty=filter_var($_POST['stock']??null,FILTER_VALIDATE_INT); if($qty!==false && $qty>=0) { $s=$pdo->prepare('UPDATE products SET stock_quantity=? WHERE id=?'); $s->execute([$qty,$id]); $_SESSION['flash']=['message'=>'Inventory updated.','type'=>'success']; } header('Location: inventory.php'); exit; }
$pageTitle='Inventory'; $active='inventory';
require_once __DIR__.'/../includes/layout.php'; $items=$pdo->query('SELECT id,name,stock_quantity,price FROM products WHERE is_active=1 ORDER BY stock_quantity ASC')->fetchAll();
?>
<div class="section-heading"><div><span class="eyebrow">STOCK CONTROL</span><h2>Inventory levels</h2></div></div>
<div class="table-card table-responsive"><table class="table align-middle"><thead><tr><th>PRODUCT</th><th>UNIT PRICE</th><th>ON HAND</th><th>STOCK STATUS</th><th>ADJUST QUANTITY</th></tr></thead><tbody>
<?php foreach($items as $i): ?><tr><td><strong><?= e($i['name']) ?></strong></td><td><?= money($i['price']) ?></td><td><?= (int)$i['stock_quantity'] ?></td><td><?php if($i['stock_quantity']<=10): ?><span class="status-pill status-cancelled">Low stock</span><?php else: ?><span class="status-pill status-completed">In stock</span><?php endif; ?></td><td><form method="post" class="d-flex gap-2"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="id" value="<?= (int)$i['id'] ?>"><input class="form-control form-control-sm inventory-input" type="number" min="0" name="stock" value="<?= (int)$i['stock_quantity'] ?>"><button class="btn btn-sm btn-outline-dark">Update</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
