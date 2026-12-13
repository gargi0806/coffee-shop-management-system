<?php
declare(strict_types=1);
session_start(); require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/auth.php'; requireLogin();
require_once __DIR__.'/../includes/layout.php'; $pageTitle='Sales reports'; $active='reports';
$daily=$pdo->query("SELECT DATE(created_at) day, COUNT(*) orders_count, SUM(total) revenue FROM orders WHERE status <> 'cancelled' AND created_at >= CURDATE()-INTERVAL 6 DAY GROUP BY DATE(created_at) ORDER BY day DESC")->fetchAll();
$best=$pdo->query("SELECT product_name,SUM(quantity) units,SUM(line_total) revenue FROM order_items GROUP BY product_name ORDER BY units DESC LIMIT 5")->fetchAll();
?>
<div class="section-heading"><div><span class="eyebrow">BUSINESS PERFORMANCE</span><h2>Sales snapshot</h2></div></div>
<div class="row g-3"><div class="col-lg-7"><div class="table-card"><div class="card-heading">Daily sales · last 7 days</div><div class="table-responsive"><table class="table"><thead><tr><th>DATE</th><th>ORDERS</th><th>REVENUE</th></tr></thead><tbody><?php if(!$daily): ?><tr><td colspan="3" class="empty-state">Sales data will appear here after your first order.</td></tr><?php endif; ?><?php foreach($daily as $d): ?><tr><td><?= e(date('d M Y',strtotime($d['day']))) ?></td><td><?= (int)$d['orders_count'] ?></td><td><?= money($d['revenue']) ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<div class="col-lg-5"><div class="table-card"><div class="card-heading">Best-selling items</div><table class="table"><thead><tr><th>ITEM</th><th>UNITS</th><th>SALES</th></tr></thead><tbody><?php if(!$best): ?><tr><td colspan="3" class="empty-state">No product sales yet.</td></tr><?php endif; ?><?php foreach($best as $b): ?><tr><td><?= e($b['product_name']) ?></td><td><?= (int)$b['units'] ?></td><td><?= money($b['revenue']) ?></td></tr><?php endforeach; ?></tbody></table></div></div></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
