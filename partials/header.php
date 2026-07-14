<?php $pageTitle = $pageTitle ?? 'Perpus Digital'; require_once __DIR__.'/../config/bootstrap.php'; ?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?> - Perpus Digital</title>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head><body>
<?php if (logged_in()): ?><div class="app-shell"><?php require __DIR__.'/sidebar.php'; ?><main class="main-content">
<header class="topbar"><button class="menu-toggle" onclick="document.body.classList.toggle('sidebar-open')">☰</button><div><h1><?= e($pageTitle) ?></h1><p><?= date('l, d F Y') ?></p></div><div class="top-user"><span class="avatar"><?= strtoupper(substr(user()['nama']??'U',0,1)) ?></span><div><b><?= e(user()['nama']??'Pengguna') ?></b><small><?= e(ucfirst(user()['role']??'')) ?></small></div></div></header>
<section class="content-wrap">
<?php foreach (get_flashes() as $f): ?><div class="alert alert-<?= e($f['type']) ?>"><span><?= e($f['message']) ?></span><button onclick="this.parentElement.remove()">×</button></div><?php endforeach; ?>
<?php endif; ?>
