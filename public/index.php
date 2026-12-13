<?php
declare(strict_types=1);
session_start();
header('Location: ' . (empty($_SESSION['user']) ? 'login.php' : 'dashboard.php'));
exit;
