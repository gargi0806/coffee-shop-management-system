<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/layout.php';
requireLogin();
$today = $pdo->query("SELECT COUNT(*) orders_count, COALESCE(SUM(total),0) revenue FROM orders WHERE DATE(created_at)=CURDATE() AND status <> 'cancelled'")->fetch();
$pending = $pdo->query("SELECT COUNT(*) FROM orders WHERE status IN ('pending','preparing')")->fetchColumn();
$lowStock = $pdo->query("SELECT COUNT(*) FROM products WHERE is_active=1 AND stock_quantity<=10")->fetchColumn();
$recent = $pdo->query("SELECT order_number,customer_name,status,total,created_at FROM orders ORDER BY id DESC LIMIT 6")->fetchAll();
$pageTitle='Overview'; $active='dashboard';
?>
<div class="welcome-panel"><div><span class="eyebrow">YOUR DAILY BRIEFING</span><h2>Good coffee. Smooth operations.</h2><p>Here's what's happening in your coffee shop today.</p></div><div class="coffee-art">☕</div></div>
<div class="row g-3 my-3">
<?php foreach ([['TODAY’S REVENUE',money($today['revenue']),'↗'],['ORDERS TODAY',(string)$today['orders_count'],'▤'],['IN PROGRESS',(string)$pending,'◷'],['LOW STOCK ITEMS',(string)$lowStock,'!']] as $card): ?>
<div class="col-12 col-sm-6 col-xl-3"><div class="stat-card"><span><?= $card[0] ?></span><strong><?= e($card[1]) ?></strong><small><?= $card[2] ?> Live overview</small></div></div><?php endforeach; ?>
</div>
<div class="section-heading"><div><span class="eyebrow">SERVICE ACTIVITY</span><h2>Recent orders</h2></div><a class="text-link" href="orders.php">View all →</a></div>
<div class="table-card table-responsive"><table class="table align-middle"><thead><tr><th>ORDER</th><th>CUSTOMER</th><th>STATUS</th><th>TOTAL</th><th>PLACED</th></tr></thead><tbody>
<?php if (!$recent): ?><tr><td colspan="5" class="empty-state">No orders yet. Create your first order from the Orders page.</td></tr><?php endif; ?>
<?php foreach ($recent as $order): ?><tr><td class="fw-semibold"><?= e($order['order_number']) ?></td><td><?= e($order['customer_name']) ?></td><td><span class="status-pill status-<?= e($order['status']) ?>"><?= e(ucfirst($order['status'])) ?></span></td><td class="fw-semibold"><?= money($order['total']) ?></td><td><?= e(date('d M, H:i',strtotime($order['created_at']))) ?></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
