<?php
require __DIR__.'/../config/bootstrap.php'; require_admin();
$id=(int)($_GET['id']??0);
$st=$conn->prepare("SELECT * FROM buku WHERE id_buku=?"); $st->bind_param('i',$id); $st->execute(); $b=$st->get_result()->fetch_assoc();
if(!$b){ flash('danger','Data buku tidak ditemukan.'); redirect('buku/index.php'); }
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 $judul=trim($_POST['judul']??''); $pengarang=trim($_POST['pengarang']??''); $penerbit=trim($_POST['penerbit']??'');
 $tahun=(int)($_POST['tahun_terbit']??0); $kategori=trim($_POST['kategori']??''); $stok=max(0,(int)($_POST['stok']??0)); $rak=trim($_POST['lokasi_rak']??'');
 if($judul===''||$pengarang===''){ flash('danger','Judul dan pengarang wajib diisi.'); }
 else { $st=$conn->prepare("UPDATE buku SET judul=?,pengarang=?,penerbit=?,tahun_terbit=?,kategori=?,stok=?,lokasi_rak=? WHERE id_buku=?"); $st->bind_param('sssisisi',$judul,$pengarang,$penerbit,$tahun,$kategori,$stok,$rak,$id); $st->execute(); flash('success','Data buku diperbarui.'); redirect('buku/index.php'); }
}
$pageTitle='Edit Buku'; require __DIR__.'/../partials/header.php'; ?>
<div class="card"><div class="card-header"><div><h3>Edit Data Buku</h3><p>Perbarui informasi koleksi.</p></div></div><form method="post"><?=csrf_field()?><div class="form-grid"><div class="form-group full"><label>Judul Buku *</label><input class="form-control" name="judul" required value="<?=e($b['judul'])?>"></div><div class="form-group"><label>Pengarang *</label><input class="form-control" name="pengarang" required value="<?=e($b['pengarang'])?>"></div><div class="form-group"><label>Penerbit</label><input class="form-control" name="penerbit" value="<?=e($b['penerbit'])?>"></div><div class="form-group"><label>Tahun Terbit</label><input class="form-control" type="number" name="tahun_terbit" value="<?=$b['tahun_terbit']?>"></div><div class="form-group"><label>Kategori</label><input class="form-control" name="kategori" value="<?=e($b['kategori'])?>"></div><div class="form-group"><label>Stok</label><input class="form-control" type="number" min="0" name="stok" value="<?=$b['stok']?>"></div><div class="form-group"><label>Lokasi Rak</label><input class="form-control" name="lokasi_rak" value="<?=e($b['lokasi_rak'])?>"></div></div><div class="actions" style="margin-top:20px"><button class="btn btn-primary">Simpan Perubahan</button><a class="btn btn-light" href="<?=base_url('buku/index.php')?>">Batal</a></div></form></div><?php require __DIR__.'/../partials/footer.php'; ?>
