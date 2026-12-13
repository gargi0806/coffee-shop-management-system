<?php
declare(strict_types=1);
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Dashboard';
$active = $active ?? '';
$flashMessage = getFlash();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= e($pageTitle) ?> · Brew & Bean</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="dashboard.php"><span class="brand-mark">B</span><span>Brew & Bean<small>COFFEE OPERATIONS</small></span></a>
    <div class="nav-label">WORKSPACE</div>
    <nav class="nav flex-column">
      <?php foreach (['dashboard'=>'Overview','menu'=>'Menu','orders'=>'Orders','inventory'=>'Inventory','reports'=>'Reports'] as $key=>$label): ?>
        <a class="nav-link <?= $active === $key ? 'active' : '' ?>" href="<?= $key ?>.php"><?= e($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="sidebar-bottom"><span class="status-dot"></span> System operational</div>
  </aside>
  <main class="main-area">
    <header class="topbar"><div><span class="eyebrow">BREW & BEAN / <?= strtoupper(e($active ?: 'workspace')) ?></span><h1><?= e($pageTitle) ?></h1></div>
      <div class="user-chip"><span class="avatar"><?= e(strtoupper(substr($_SESSION['user']['name'] ?? 'A',0,1))) ?></span><span><?= e($_SESSION['user']['name'] ?? 'Administrator') ?></span><a href="logout.php">Sign out</a></div>
    </header>
    <?php if ($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?>"><?= e($flashMessage['message']) ?></div><?php endif; ?>
