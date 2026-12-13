<?php
declare(strict_types=1);
session_start(); require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/auth.php'; require_once __DIR__.'/../includes/csrf.php'; requireLogin();
if ($_SERVER['REQUEST_METHOD']==='POST') {
 verifyCsrf(); $id=(int)($_POST['order_id']??0); $status=$_POST['status']??'';
 if (in_array($status,['pending','preparing','ready','completed','cancelled'],true)) { $s=$pdo->prepare('UPDATE orders SET status=? WHERE id=?'); $s->execute([$status,$id]); $_SESSION['flash']=['message'=>'Order status updated.','type'=>'success']; }
 header('Location: orders.php'); exit;
}
require_once __DIR__.'/../includes/layout.php'; $pageTitle='Order management'; $active='orders';
$orders=$pdo->query('SELECT * FROM orders ORDER BY id DESC LIMIT 100')->fetchAll();
?>
<div class="section-heading"><div><span class="eyebrow">LIVE SERVICE QUEUE</span><h2>Customer orders</h2></div><a class="btn btn-coffee" href="order-create.php">+ New order</a></div>
<div class="table-card table-responsive"><table class="table align-middle"><thead><tr><th>ORDER</th><th>CUSTOMER</th><th>STATUS</th><th>TOTAL</th><th>DATE</th><th>UPDATE</th></tr></thead><tbody>
<?php if(!$orders): ?><tr><td colspan="6" class="empty-state">No orders yet. Create one to get started.</td></tr><?php endif; ?>
<?php foreach($orders as $o): ?><tr><td><strong><?= e($o['order_number']) ?></strong></td><td><?= e($o['customer_name']) ?></td><td><span class="status-pill status-<?= e($o['status']) ?>"><?= e(ucfirst($o['status'])) ?></span></td><td><?= money($o['total']) ?></td><td><?= e(date('d M Y, H:i',strtotime($o['created_at']))) ?></td><td><form method="post" class="d-flex gap-2"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>"><select name="status" class="form-select form-select-sm"><?php foreach(['pending','preparing','ready','completed','cancelled'] as $s): ?><option <?= $s===$o['status']?'selected':'' ?> value="<?= $s ?>"><?= ucfirst($s) ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-outline-dark">Save</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
