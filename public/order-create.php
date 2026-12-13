<?php
declare(strict_types=1);
session_start(); require_once __DIR__.'/../includes/db.php'; require_once __DIR__.'/../includes/auth.php'; require_once __DIR__.'/../includes/csrf.php'; requireLogin();
$products=$pdo->query('SELECT id,name,price,stock_quantity FROM products WHERE is_active=1 AND stock_quantity>0 ORDER BY name')->fetchAll();
$error='';
if($_SERVER['REQUEST_METHOD']==='POST') {
 verifyCsrf(); $customer=trim($_POST['customer_name']??''); $quantities=$_POST['quantity']??[];
 if($customer==='' || !is_array($quantities)) $error='Enter a customer name and valid items.';
 else {
  try {
   $pdo->beginTransaction(); $items=[]; $subtotal=0;
   $find=$pdo->prepare('SELECT id,name,price,stock_quantity FROM products WHERE id=? AND is_active=1 FOR UPDATE');
   foreach($quantities as $productId=>$quantity) {
    $qty=filter_var($quantity,FILTER_VALIDATE_INT); if(!$qty) continue;
    $find->execute([(int)$productId]); $p=$find->fetch();
    if(!$p || $qty<0 || $qty>$p['stock_quantity']) throw new RuntimeException('Requested quantity is unavailable for one or more products.');
    $line=(float)$p['price']*$qty; $subtotal+=$line; $items[]=[$p,$qty,$line];
   }
   if(!$items) throw new RuntimeException('Add at least one item.');
   $tax=round($subtotal*0.05,2); $total=$subtotal+$tax; $number='BB-'.date('ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
   $stmt=$pdo->prepare('INSERT INTO orders(order_number,customer_name,status,subtotal,tax,total,created_by) VALUES(?,?,\'pending\',?,?,?,?)');
   $stmt->execute([$number,$customer,$subtotal,$tax,$total,$_SESSION['user']['id']]); $orderId=(int)$pdo->lastInsertId();
   $add=$pdo->prepare('INSERT INTO order_items(order_id,product_id,product_name,unit_price,quantity,line_total) VALUES(?,?,?,?,?,?)');
   $stock=$pdo->prepare('UPDATE products SET stock_quantity=stock_quantity-? WHERE id=?');
   foreach($items as [$p,$qty,$line]) { $add->execute([$orderId,$p['id'],$p['name'],$p['price'],$qty,$line]); $stock->execute([$qty,$p['id']]); }
   $pdo->commit(); $_SESSION['flash']=['message'=>"Order $number created successfully. Total: ₹".number_format($total,2),'type'=>'success']; header('Location: orders.php'); exit;
  } catch(Throwable $ex) { if($pdo->inTransaction()) $pdo->rollBack(); $error=$ex->getMessage(); }
 }
}
require_once __DIR__.'/../includes/layout.php'; $pageTitle='Create order'; $active='orders';
?>
<div class="section-heading"><div><span class="eyebrow">NEW SALE</span><h2>Start an order</h2></div><a class="text-link" href="orders.php">← Back to orders</a></div>
<?php if($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<div class="form-card order-form"><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><label class="form-label">Customer name</label><input class="form-control mb-4" name="customer_name" required>
<h3>Choose items</h3><?php foreach($products as $p): ?><div class="product-row"><div><strong><?= e($p['name']) ?></strong><small><?= money($p['price']) ?> · <?= (int)$p['stock_quantity'] ?> available</small></div><input class="form-control qty-input" type="number" min="0" max="<?= (int)$p['stock_quantity'] ?>" value="0" name="quantity[<?= (int)$p['id'] ?>]"></div><?php endforeach; ?>
<p class="muted small mt-3">A 5% illustrative tax is added to the order total. Adjust the rate in order-create.php to match your local requirements.</p><button class="btn btn-coffee mt-2">Create order & generate bill</button></form></div>
<?php require __DIR__.'/../includes/footer.php'; ?>
