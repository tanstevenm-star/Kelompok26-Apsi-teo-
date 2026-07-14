<?php
require __DIR__.'/config/bootstrap.php'; require_login();
if (is_admin()) {
 $totalBuku=(int)$conn->query("SELECT COUNT(*) c FROM buku")->fetch_assoc()['c'];
 $totalStok=(int)$conn->query("SELECT COALESCE(SUM(stok),0) c FROM buku")->fetch_assoc()['c'];
 $totalAnggota=(int)$conn->query("SELECT COUNT(*) c FROM anggota WHERE status_keanggotaan='aktif'")->fetch_assoc()['c'];
 $dipinjam=(int)$conn->query("SELECT COUNT(*) c FROM peminjaman WHERE status='dipinjam'")->fetch_assoc()['c'];
 $denda=(int)$conn->query("SELECT COALESCE(SUM(jumlah_denda),0) c FROM denda WHERE status_bayar='belum_bayar'")->fetch_assoc()['c'];
 $recent=$conn->query("SELECT p.*,a.nama anggota,b.judul FROM peminjaman p JOIN anggota a ON a.id_anggota=p.id_anggota JOIN buku b ON b.id_buku=p.id_buku ORDER BY p.id_peminjaman DESC LIMIT 6");
 $popular=$conn->query("SELECT b.judul,COUNT(p.id_peminjaman) total FROM buku b LEFT JOIN peminjaman p ON p.id_buku=b.id_buku GROUP BY b.id_buku ORDER BY total DESC,b.judul LIMIT 5");
} else {
 $aid=(int)user()['anggota_id'];
 $totalBuku=(int)$conn->query("SELECT COUNT(*) c FROM buku")->fetch_assoc()['c'];
 $stmt=$conn->prepare("SELECT COUNT(*) c FROM peminjaman WHERE id_anggota=? AND status='dipinjam'");$stmt->bind_param('i',$aid);$stmt->execute();$dipinjam=(int)$stmt->get_result()->fetch_assoc()['c'];
 $stmt=$conn->prepare("SELECT COUNT(*) c FROM peminjaman WHERE id_anggota=?");$stmt->bind_param('i',$aid);$stmt->execute();$riwayat=(int)$stmt->get_result()->fetch_assoc()['c'];
 $stmt=$conn->prepare("SELECT COALESCE(SUM(d.jumlah_denda),0) c FROM denda d JOIN pengembalian pg ON pg.id_pengembalian=d.id_pengembalian JOIN peminjaman p ON p.id_peminjaman=pg.id_peminjaman WHERE p.id_anggota=? AND d.status_bayar='belum_bayar'");$stmt->bind_param('i',$aid);$stmt->execute();$denda=(int)$stmt->get_result()->fetch_assoc()['c'];
 $stmt=$conn->prepare("SELECT p.*,b.judul FROM peminjaman p JOIN buku b ON b.id_buku=p.id_buku WHERE p.id_anggota=? ORDER BY p.id_peminjaman DESC LIMIT 6");$stmt->bind_param('i',$aid);$stmt->execute();$recent=$stmt->get_result();
 $stmt=$conn->prepare("SELECT p.*,b.judul,DATEDIFF(p.tanggal_jatuh_tempo,CURDATE()) sisa FROM peminjaman p JOIN buku b ON b.id_buku=p.id_buku WHERE p.id_anggota=? AND p.status='dipinjam' AND p.tanggal_jatuh_tempo<=DATE_ADD(CURDATE(),INTERVAL 3 DAY) ORDER BY p.tanggal_jatuh_tempo");$stmt->bind_param('i',$aid);$stmt->execute();$notif=$stmt->get_result();
}
$pageTitle='Dashboard'; require __DIR__.'/partials/header.php';
?>
<div class="hero"><div><h2>Halo, <?= e(explode(' ',user()['nama'])[0]) ?>! 👋</h2><p><?= is_admin()?'Pantau seluruh aktivitas perpustakaan dan kelola layanan dengan mudah.':'Cari buku, lakukan peminjaman, dan pantau tanggal jatuh tempo Anda.' ?></p></div></div>
<div class="stats">
<div class="stat-card"><div class="stat-icon">📚</div><div><h3><?= $totalBuku ?></h3><p>Judul Buku</p></div></div>
<?php if(is_admin()): ?><div class="stat-card"><div class="stat-icon">📦</div><div><h3><?= $totalStok ?></h3><p>Total Stok</p></div></div><div class="stat-card"><div class="stat-icon">👥</div><div><h3><?= $totalAnggota ?></h3><p>Anggota Aktif</p></div></div><?php else: ?><div class="stat-card"><div class="stat-icon">◷</div><div><h3><?= $riwayat ?></h3><p>Total Riwayat</p></div></div><?php endif; ?>
<div class="stat-card"><div class="stat-icon">⇄</div><div><h3><?= $dipinjam ?></h3><p>Sedang Dipinjam</p></div></div>
<div class="stat-card"><div class="stat-icon">💳</div><div><h3 style="font-size:17px"><?= rupiah($denda) ?></h3><p>Denda Belum Dibayar</p></div></div>
</div>
<div class="grid-2"><div class="card"><div class="card-header"><div><h3>Aktivitas Peminjaman Terbaru</h3><p>Daftar transaksi terakhir dalam sistem</p></div><a class="btn btn-light btn-sm" href="<?= base_url(is_admin()?'peminjaman/index.php':'riwayat.php') ?>">Lihat Semua</a></div><div class="table-wrap"><table class="table"><thead><tr><th>Buku</th><?php if(is_admin()):?><th>Anggota</th><?php endif?><th>Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead><tbody><?php while($r=$recent->fetch_assoc()):?><tr><td><b><?=e($r['judul'])?></b></td><?php if(is_admin()):?><td><?=e($r['anggota'])?></td><?php endif?><td><?=date('d/m/Y',strtotime($r['tanggal_pinjam']))?></td><td><?=date('d/m/Y',strtotime($r['tanggal_jatuh_tempo']))?></td><td><?=badge_status($r['status'])?></td></tr><?php endwhile;?></tbody></table></div></div>
<div class="card"><div class="card-header"><div><h3><?= is_admin()?'Buku Terpopuler':'Notifikasi Jatuh Tempo' ?></h3><p><?= is_admin()?'Berdasarkan jumlah transaksi':'Pengingat pengembalian buku' ?></p></div></div><?php if(is_admin()): $max=1;$arr=[];while($r=$popular->fetch_assoc()){$arr[]=$r;$max=max($max,(int)$r['total']);}foreach($arr as $r):?><div class="metric"><div class="metric-head"><span><?=e($r['judul'])?></span><b><?=$r['total']?>x</b></div><div class="progress"><span style="width:<?=((int)$r['total']/$max)*100?>%"></span></div></div><?php endforeach; else: if($notif->num_rows===0):?><div class="empty">✅<b>Tidak ada pengingat</b>Semua peminjaman masih aman.</div><?php else:while($n=$notif->fetch_assoc()):?><div class="notif <?=$n['sisa']<0?'danger':''?>"><b><?=e($n['judul'])?></b><br><?=$n['sisa']<0?'Terlambat '.abs($n['sisa']).' hari':'Jatuh tempo dalam '.$n['sisa'].' hari'?> · <?=date('d/m/Y',strtotime($n['tanggal_jatuh_tempo']))?></div><?php endwhile;endif;endif;?></div></div>
<?php require __DIR__.'/partials/footer.php'; ?>
