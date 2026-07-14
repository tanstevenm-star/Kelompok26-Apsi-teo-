<?php
require __DIR__.'/config/bootstrap.php'; require_login();
if ($_SERVER['REQUEST_METHOD']==='POST' && !is_admin()) {
 verify_csrf(); $bookId=(int)($_POST['book_id']??0); $aid=(int)user()['anggota_id'];
 $conn->begin_transaction();
 try {
  $st=$conn->prepare("SELECT * FROM buku WHERE id_buku=? FOR UPDATE");$st->bind_param('i',$bookId);$st->execute();$book=$st->get_result()->fetch_assoc();
  if(!$book||$book['stok']<=0) throw new Exception('Stok buku tidak tersedia.');
  $st=$conn->prepare("SELECT COUNT(*) c FROM peminjaman WHERE id_anggota=? AND status='dipinjam'");$st->bind_param('i',$aid);$st->execute();if((int)$st->get_result()->fetch_assoc()['c']>=3) throw new Exception('Batas maksimal 3 buku sedang tercapai.');
  $st=$conn->prepare("SELECT COUNT(*) c FROM denda d JOIN pengembalian pg ON pg.id_pengembalian=d.id_pengembalian JOIN peminjaman p ON p.id_peminjaman=pg.id_peminjaman WHERE p.id_anggota=? AND d.status_bayar='belum_bayar'");$st->bind_param('i',$aid);$st->execute();if((int)$st->get_result()->fetch_assoc()['c']>0) throw new Exception('Selesaikan denda yang belum dibayar terlebih dahulu.');
  $st=$conn->prepare("SELECT COUNT(*) c FROM peminjaman WHERE id_anggota=? AND id_buku=? AND status='dipinjam'");$st->bind_param('ii',$aid,$bookId);$st->execute();if((int)$st->get_result()->fetch_assoc()['c']>0) throw new Exception('Buku ini sedang Anda pinjam.');
  $adminId=1;$today=date('Y-m-d');$due=date('Y-m-d',strtotime('+7 days'));
  $st=$conn->prepare("INSERT INTO peminjaman(id_anggota,id_admin,id_buku,tanggal_pinjam,tanggal_jatuh_tempo,status) VALUES(?,?,?,?,?,'dipinjam')");$st->bind_param('iiiss',$aid,$adminId,$bookId,$today,$due);$st->execute();
  $st=$conn->prepare("UPDATE buku SET stok=stok-1 WHERE id_buku=?");$st->bind_param('i',$bookId);$st->execute();
  $conn->commit(); flash('success','Peminjaman berhasil. Jatuh tempo: '.date('d/m/Y',strtotime($due)).'.');
 } catch(Throwable $e){$conn->rollback();flash('danger',$e->getMessage());}
 redirect('katalog.php');
}
$q=trim($_GET['q']??'');$cat=trim($_GET['kategori']??'');
$sql="SELECT * FROM buku WHERE (judul LIKE ? OR pengarang LIKE ? OR penerbit LIKE ?)".($cat!==''?" AND kategori=?":"")." ORDER BY judul";
$like='%'.$q.'%';$st=$conn->prepare($sql);if($cat!=='')$st->bind_param('ssss',$like,$like,$like,$cat);else$st->bind_param('sss',$like,$like,$like);$st->execute();$books=$st->get_result();$cats=$conn->query("SELECT DISTINCT kategori FROM buku WHERE kategori<>'' ORDER BY kategori");
$pageTitle='Katalog Buku';require __DIR__.'/partials/header.php';?>
<div class="toolbar"><form class="search-form"><input class="form-control" name="q" value="<?=e($q)?>" placeholder="Cari judul, pengarang, atau penerbit..."><select class="form-control" name="kategori" style="max-width:180px"><option value="">Semua Kategori</option><?php while($c=$cats->fetch_assoc()):?><option <?= $cat===$c['kategori']?'selected':'' ?>><?=e($c['kategori'])?></option><?php endwhile?></select><button class="btn btn-primary">Cari</button></form><?php if(is_admin()):?><a class="btn btn-primary" href="<?=base_url('buku/tambah.php')?>">+ Tambah Buku</a><?php endif?></div>
<div class="book-grid"><?php while($b=$books->fetch_assoc()):?><article class="book-card"><div class="book-cover">📖<small><?=e($b['kategori'])?></small></div><div class="book-body"><h3><?=e($b['judul'])?></h3><p>✍ <?=e($b['pengarang'])?></p><p>🏢 <?=e($b['penerbit'])?> · <?=e((string)$b['tahun_terbit'])?></p><p>📍 Rak <?=e($b['lokasi_rak'])?></p><div class="book-actions"><span class="badge <?=$b['stok']>0?'badge-success':'badge-danger'?>"><?=$b['stok']>0?'Tersedia '.$b['stok']:'Stok Habis'?></span><?php if(!is_admin()):?><form method="post"><?=csrf_field()?><input type="hidden" name="book_id" value="<?=$b['id_buku']?>"><button class="btn btn-primary btn-sm" <?=$b['stok']<=0?'disabled':''?>>Pinjam</button></form><?php else:?><a class="btn btn-light btn-sm" href="<?=base_url('buku/edit.php?id='.$b['id_buku'])?>">Edit</a><?php endif?></div></div></article><?php endwhile;if($books->num_rows===0):?><div class="card empty" style="grid-column:1/-1">🔎<b>Buku tidak ditemukan</b>Coba gunakan kata kunci lain.</div><?php endif?></div>
<?php require __DIR__.'/partials/footer.php';?>
