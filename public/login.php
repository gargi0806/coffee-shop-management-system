<?php
declare(strict_types=1);
session_start();
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/csrf.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = filter_var(trim($_POST['email'] ?? ''), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email = ?');
    $stmt->execute([$email ?: '']);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>$user['id'],'name'=>$user['name'],'email'=>$user['email'],'role'=>$user['role']];
        redirect('dashboard.php');
    }
    $error = 'The email or password is incorrect.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in · Brew & Bean</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/css/style.css" rel="stylesheet"></head>
<body class="login-page"><div class="login-card"><div class="brand login-brand"><span class="brand-mark">B</span><span>Brew & Bean<small>COFFEE OPERATIONS</small></span></div>
<p class="eyebrow mt-4">WELCOME BACK</p><h1>Sign in to your workspace</h1><p class="muted">Manage today's service, one cup at a time.</p>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<label class="form-label">Email address</label><input class="form-control mb-3" type="email" name="email" required autocomplete="username">
<label class="form-label">Password</label><input class="form-control mb-4" type="password" name="password" required autocomplete="current-password">
<button class="btn btn-coffee w-100">Sign in</button></form><p class="small muted mt-4 mb-0">Create your first admin with the local setup script.</p></div></body></html>
