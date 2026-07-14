<aside class="sidebar"><div class="brand"><div class="brand-icon">📚</div><div><strong>PERPUS</strong><span>DIGITAL</span></div></div>
<nav>
<a class="<?= basename($_SERVER['PHP_SELF'])==='dashboard.php'?'active':'' ?>" href="<?= base_url('dashboard.php') ?>"><span>▦</span> Dashboard</a>
<a class="<?= basename($_SERVER['PHP_SELF'])==='katalog.php'?'active':'' ?>" href="<?= base_url('katalog.php') ?>"><span>⌕</span> Katalog Buku</a>
<?php if (is_admin()): ?>
<div class="nav-label">MANAJEMEN</div>
<a href="<?= base_url('buku/index.php') ?>"><span>▤</span> Data Buku</a>
<a href="<?= base_url('anggota/index.php') ?>"><span>♙</span> Data Anggota</a>
<a href="<?= base_url('peminjaman/index.php') ?>"><span>⇄</span> Peminjaman</a>
<a href="<?= base_url('laporan/index.php') ?>"><span>▥</span> Laporan</a>
<?php else: ?>
<div class="nav-label">AKUN SAYA</div>
<a href="<?= base_url('riwayat.php') ?>"><span>◷</span> Riwayat & Notifikasi</a>
<?php endif; ?>
</nav><div class="sidebar-bottom"><a href="<?= base_url('logout.php') ?>"><span>↪</span> Keluar</a></div></aside>
