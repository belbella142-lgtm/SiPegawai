<?php
session_start();
require __DIR__.'/../config/config.php';
require __DIR__.'/../app/models.php';
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function rp($n){return 'Rp'.number_format((float)$n,0,',','.');}
function flash($t,$m){$_SESSION['f']=[$t,$m];}
function go($u){header("Location: $u");exit;}

// ====== CONTROLLER: aksi POST ======
if($_SERVER['REQUEST_METHOD']==='POST'){
 $a=$_POST['aksi']??''; $back='?p='.urlencode($_POST['back']??'pegawai');
 try{
  if($a==='simpan_pegawai'){
    $id=$_POST['id']??''; $nama=trim($_POST['nama']??''); $jab=trim($_POST['jabatan']??'');
    $gaji=(float)($_POST['gaji']??0); $dept=$_POST['id_dept']??''; $atasan=($_POST['id_atasan']??'')?:null;
    if($nama===''||$dept===''||$gaji<=0) throw new RuntimeException('Nama, departemen, dan gaji (> 0) wajib diisi.');
    if($atasan!==null&&$atasan===$id) throw new RuntimeException('Pegawai tidak boleh menjadi atasan dirinya sendiri.');
    if($atasan!==null&&!q('SELECT 1 FROM pegawai WHERE id_pegawai=?',[$atasan])) throw new RuntimeException('Atasan harus pegawai yang sudah ada.');
    if($id) x('UPDATE pegawai SET nama=?,jabatan=?,gaji=?,id_dept=?,id_atasan=? WHERE id_pegawai=?',[$nama,$jab,$gaji,$dept,$atasan,$id]);
    else { $m=q('SELECT MAX(id_pegawai) m FROM pegawai')[0]['m']??'E000'; $id=sprintf('E%03d',(int)substr($m,1)+1);
           x('INSERT INTO pegawai VALUES (?,?,?,?,?,?)',[$id,$nama,$jab,$gaji,$dept,$atasan]); }
    flash('success','Data pegawai tersimpan.'); go('?p=pegawai');
  }
  if($a==='hapus_pegawai'){
    $id=$_POST['id'];
    if(q('SELECT COUNT(*) c FROM pegawai WHERE id_atasan=?',[$id])[0]['c']>0) throw new RuntimeException('Pegawai ini tidak dapat dihapus karena masih memiliki bawahan.');
    if(q('SELECT COUNT(*) c FROM penugasan WHERE id_pegawai=?',[$id])[0]['c']>0) throw new RuntimeException('Pegawai ini tidak dapat dihapus karena memiliki penugasan proyek.');
    x('DELETE FROM pegawai WHERE id_pegawai=?',[$id]); flash('success','Pegawai dihapus.'); go('?p=pegawai');
  }
  if($a==='tambah_tugas'){
    $j=(int)$_POST['jam']; if($j<=0) throw new RuntimeException('Jam kerja harus lebih dari 0.');
    x('INSERT INTO penugasan VALUES (?,?,?)',[$_POST['id_pegawai'],$_POST['id_proyek'],$j]);
    flash('success','Penugasan ditambahkan.'); go('?p=proyek');
  }
  if($a==='hapus_tugas'){ x('DELETE FROM penugasan WHERE id_pegawai=? AND id_proyek=?',[$_POST['id_pegawai'],$_POST['id_proyek']]); flash('success','Penugasan dihapus.'); go('?p=proyek'); }
  if($a==='gaji_proses'){
    $pct=(float)$_POST['pct']; if($pct<=0||$pct>100) throw new RuntimeException('Persentase harus 0–100.');
    $pdo=db(); $pdo->beginTransaction();
    try{ $n=naikkanGaji($_POST['dept'],$pct); $pdo->commit(); }catch(Throwable $t){ $pdo->rollBack(); throw $t; }
    flash('success',"Berhasil: UPDATE mengubah $n baris. Daftar pegawai dimuat ulang dari view v_pegawai_dept."); go('?p=penggajian');
  }
 }catch(RuntimeException $ex){ flash('danger',$ex->getMessage()); go($back);
 }catch(PDOException $ex){
   flash('danger',$ex->getCode()==='23000'?'Operasi ditolak: data sudah ada atau masih dipakai data lain.':'Terjadi galat basis data.'); go($back); }
}

// ====== VIEW ======
$p=$_GET['p']??'pegawai';
$menu=['struktur'=>'Struktur Organisasi','pegawai'=>'Pegawai','departemen'=>'Departemen','proyek'=>'Proyek','penggajian'=>'Penggajian'];
function tree($rows,$par){ $o=''; foreach($rows as $r) if($r['id_atasan']===$par){
  $o.='<li><span class="badge text-bg-primary">'.e($r['nama']).'</span> <small>'.e($r['jabatan']).' · '.rp($r['gaji']).'</small>'.tree($rows,$r['id_pegawai']).'</li>'; }
  return $o?'<ul>'.$o.'</ul>':''; }
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SiPegawai</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-dark bg-dark px-3"><span class="navbar-brand">SiPegawai</span><span class="text-white-50">Staf SDM</span></nav>
<div class="container-fluid"><div class="row">
<div class="col-md-2 bg-light min-vh-100 p-3"><div class="nav flex-column">
<?php foreach($menu as $k=>$v): ?><a class="nav-link <?=$p===$k||($p==='form'&&$k==='pegawai')?'fw-bold active':''?>" href="?p=<?=$k?>"><?=$v?></a><?php endforeach ?>
</div></div><main class="col-md-10 p-4">
<?php if(!empty($_SESSION['f'])){ [$t,$m]=$_SESSION['f']; unset($_SESSION['f']); echo "<div class='alert alert-$t'>".e($m)."</div>"; } ?>

<?php if($p==='struktur'): $b=dataBagan(); ?>
<h3>Struktur Organisasi <small class="text-muted fs-6">5a</small></h3>
<style>.tree ul{list-style:none;border-left:2px solid #ccc;margin-left:10px;padding-left:18px}.tree li{margin:8px 0}</style>
<div class="card card-body tree"><?=tree($b,null)?></div>
<h5 class="mt-4">Rentang Kendali (atasan ≥ 3 bawahan) <small class="text-muted fs-6">5f</small></h5>
<table class="table table-sm w-50"><tr><th>Atasan</th><th>Jumlah Bawahan</th></tr>
<?php foreach(atasanBanyak() as $r): ?><tr><td><?=e($r['nama'])?></td><td><?=$r['jumlah_bawahan']?></td></tr><?php endforeach ?></table>

<?php elseif($p==='pegawai'): $cari=$_GET['cari']??''; $d=$_GET['dept']??''; ?>
<div class="d-flex justify-content-between"><h3>Data Pegawai</h3><a class="btn btn-primary align-self-center" href="?p=form">+ Tambah Pegawai</a></div>
<p class="text-muted">Sumber: view v_pegawai_dept + self join atasan (5a, 5e)</p>
<form class="row g-2 mb-3"><input type="hidden" name="p" value="pegawai">
<div class="col-4"><input name="cari" class="form-control" placeholder="Cari nama/jabatan..." value="<?=e($cari)?>"></div>
<div class="col-3"><select name="dept" class="form-select"><option value="">Semua departemen</option>
<?php foreach(daftarDept() as $x): ?><option value="<?=$x['id_dept']?>" <?=$d===$x['id_dept']?'selected':''?>><?=e($x['nama_dept'])?></option><?php endforeach ?></select></div>
<div class="col"><button class="btn btn-outline-secondary">Cari</button></div></form>
<table class="table table-bordered align-middle"><tr><th>ID</th><th>Nama</th><th>Jabatan</th><th>Departemen</th><th>Atasan</th><th>Gaji</th><th>Proyek</th><th>Aksi</th></tr>
<?php foreach(pegawaiList($cari,$d) as $r): ?>
<tr><td><?=$r['id_pegawai']?></td><td><?=e($r['nama'])?></td><td><?=e($r['jabatan'])?></td><td><?=e($r['nama_dept'])?></td><td><?=e($r['atasan'])?></td>
<td class="<?=$r['anomali']?'text-danger fw-bold':''?>"><?=rp($r['gaji'])?><?=$r['anomali']?' ⚠':''?></td>
<td><?=$r['jml_proyek']==0?'<span class="badge text-bg-warning">tanpa proyek</span>':$r['jml_proyek']?></td>
<td><a class="btn btn-sm btn-outline-primary" href="?p=form&id=<?=$r['id_pegawai']?>">Ubah</a>
<form method="post" class="d-inline" onsubmit="return confirm('Hapus pegawai ini?')"><input type="hidden" name="aksi" value="hapus_pegawai"><input type="hidden" name="id" value="<?=$r['id_pegawai']?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr>
<?php endforeach ?></table>
<small>Merah (⚠): gaji lebih besar dari atasan langsung (5j) · Kuning: belum ditugaskan ke proyek (5g)</small>

<?php elseif($p==='form'): $id=$_GET['id']??''; $r=$id?(q('SELECT * FROM pegawai WHERE id_pegawai=?',[$id])[0]??[]):[]; ?>
<h3><?=$id?'Ubah':'Tambah'?> Pegawai</h3>
<form method="post" class="col-md-6"><input type="hidden" name="aksi" value="simpan_pegawai"><input type="hidden" name="id" value="<?=e($id)?>"><input type="hidden" name="back" value="pegawai">
<label class="form-label">Nama</label><input name="nama" class="form-control mb-2" required value="<?=e($r['nama']??'')?>">
<label class="form-label">Jabatan</label><input name="jabatan" class="form-control mb-2" value="<?=e($r['jabatan']??'')?>">
<label class="form-label">Gaji (Rp)</label><input type="number" name="gaji" min="1" class="form-control mb-2" required value="<?=e($r['gaji']??'')?>">
<label class="form-label">Departemen</label><select name="id_dept" class="form-select mb-2" required><option value="">Pilih</option>
<?php foreach(daftarDept() as $x): ?><option value="<?=$x['id_dept']?>" <?=($r['id_dept']??'')===$x['id_dept']?'selected':''?>><?=e($x['nama_dept'])?></option><?php endforeach ?></select>
<label class="form-label">Atasan</label><select name="id_atasan" class="form-select mb-3"><option value="">– tanpa atasan –</option>
<?php foreach(semuaPegawai() as $x): if($x['id_pegawai']===$id) continue; ?><option value="<?=$x['id_pegawai']?>" <?=($r['id_atasan']??'')===$x['id_pegawai']?'selected':''?>><?=e($x['nama'])?></option><?php endforeach ?></select>
<button class="btn btn-primary">Simpan</button> <a class="btn btn-secondary" href="?p=pegawai">Batal</a></form>

<?php elseif($p==='departemen'): ?>
<h3>Departemen</h3><h5>Statistik Gaji <small class="text-muted fs-6">5b, 5c</small></h5>
<table class="table table-bordered"><tr><th>Departemen</th><th>Pegawai</th><th>Rata-rata</th><th>Maks</th><th>Min</th></tr>
<?php foreach(statDept() as $r): $kosong=$r['jumlah_pegawai']==0; ?><tr class="<?=$kosong?'table-secondary':''?>"><td><?=e($r['nama_dept'])?></td>
<?php if($kosong): ?><td colspan="4"><span class="badge text-bg-secondary">tanpa pegawai</span></td><?php else: ?>
<td><?=$r['jumlah_pegawai']?></td><td><?=rp($r['rata_gaji'])?></td><td><?=rp($r['gaji_max'])?></td><td><?=rp($r['gaji_min'])?></td><?php endif ?></tr><?php endforeach ?></table>
<h5>Proyek & Anggaran <small class="text-muted fs-6">5h</small></h5>
<table class="table table-bordered w-75"><tr><th>Departemen</th><th>Jumlah Proyek</th><th>Total Anggaran</th></tr>
<?php foreach(proyekDept() as $r): ?><tr><td><?=e($r['nama_dept'])?></td><td><?=$r['jumlah_proyek']?></td><td><?=rp($r['total_anggaran'])?></td></tr><?php endforeach ?></table>

<?php elseif($p==='proyek'): $pg=semuaPegawai(); $tim=timProyek(); ?>
<h3>Proyek</h3><h5>Tim & Jam Kerja <small class="text-muted fs-6">5d</small></h5>
<table class="table table-bordered w-75"><tr><th>Proyek</th><th>Anggota</th><th>Total Jam</th></tr>
<?php foreach($tim as $r): ?><tr><td><?=e($r['nama_proyek'])?></td><td><?=$r['jumlah_anggota']?></td><td><?=$r['total_jam']?></td></tr><?php endforeach ?></table>
<h5>Kelola Penugasan</h5>
<form method="post" class="row g-2 mb-3"><input type="hidden" name="aksi" value="tambah_tugas"><input type="hidden" name="back" value="proyek">
<div class="col-3"><select name="id_pegawai" class="form-select"><?php foreach($pg as $x): ?><option value="<?=$x['id_pegawai']?>"><?=e($x['nama'])?></option><?php endforeach ?></select></div>
<div class="col-3"><select name="id_proyek" class="form-select"><?php foreach($tim as $x): ?><option value="<?=$x['id_proyek']?>"><?=e($x['nama_proyek'])?></option><?php endforeach ?></select></div>
<div class="col-2"><input type="number" name="jam" min="1" class="form-control" placeholder="Jam" required></div><div class="col"><button class="btn btn-primary">Tugaskan</button></div></form>
<table class="table table-sm w-75"><tr><th>Proyek</th><th>Pegawai</th><th>Jam</th><th></th></tr>
<?php foreach(anggotaProyek() as $r): ?><tr><td><?=e($r['nama_proyek'])?></td><td><?=e($r['nama'])?></td><td><?=$r['jam_kerja']?></td><td>
<form method="post" onsubmit="return confirm('Hapus penugasan?')"><input type="hidden" name="aksi" value="hapus_tugas"><input type="hidden" name="back" value="proyek"><input type="hidden" name="id_pegawai" value="<?=$r['id_pegawai']?>"><input type="hidden" name="id_proyek" value="<?=$r['id_proyek']?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form></td></tr><?php endforeach ?></table>
<h5>Pegawai di &gt; 2 Proyek <small class="text-muted fs-6">5i</small></h5>
<ul><?php foreach(multiProyek() as $r): ?><li><?=e($r['nama'])?> — <?=$r['jumlah_proyek']?> proyek</li><?php endforeach ?></ul>

<?php elseif($p==='penggajian'): $dp=$_GET['dept']??''; $pc=(float)($_GET['pct']??0); ?>
<h3>Penyesuaian Gaji Massal <small class="text-muted fs-6">5e</small></h3>
<form class="row g-2 mb-3"><input type="hidden" name="p" value="penggajian">
<div class="col-3"><select name="dept" class="form-select" required><option value="">Pilih departemen</option>
<?php foreach(daftarDept() as $x): ?><option value="<?=$x['id_dept']?>" <?=$dp===$x['id_dept']?'selected':''?>><?=e($x['nama_dept'])?></option><?php endforeach ?></select></div>
<div class="col-2"><input type="number" step="0.1" min="0.1" max="100" name="pct" class="form-control" placeholder="Kenaikan %" value="<?=$pc?:''?>" required></div>
<div class="col"><button class="btn btn-outline-primary">Pratinjau</button></div></form>
<?php if($dp&&$pc>0): $pv=pratinjauGaji($dp,$pc); $tot=0; ?>
<h5>Pratinjau Perubahan (<?=count($pv)?> pegawai)</h5>
<table class="table table-bordered"><tr><th>Nama</th><th>Jabatan</th><th>Gaji Lama</th><th>Gaji Baru</th><th>Selisih</th></tr>
<?php foreach($pv as $r): $s=$r['gaji_baru']-$r['gaji_lama']; $tot+=$s; ?><tr><td><?=e($r['nama'])?></td><td><?=e($r['jabatan'])?></td><td><?=rp($r['gaji_lama'])?></td><td><?=rp($r['gaji_baru'])?></td><td>+<?=rp($s)?></td></tr><?php endforeach ?>
<tr class="fw-bold"><td colspan="4">Total kenaikan beban gaji</td><td>+<?=rp($tot)?></td></tr></table>
<?php if($pv): ?><button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#m">Proses Kenaikan</button>
<div class="modal fade" id="m"><div class="modal-dialog"><form method="post" class="modal-content"><div class="modal-header"><h5>Konfirmasi Penyesuaian Gaji</h5></div>
<div class="modal-body">Gaji <?=count($pv)?> pegawai akan dinaikkan <?=$pc?>%. Dijalankan dalam satu transaksi dan tidak dapat dibatalkan otomatis.
<input type="hidden" name="aksi" value="gaji_proses"><input type="hidden" name="back" value="penggajian"><input type="hidden" name="dept" value="<?=e($dp)?>"><input type="hidden" name="pct" value="<?=$pc?>"></div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Ya, Proses</button></div></form></div></div><?php endif ?>
<?php endif ?>
<h5 class="mt-4">Anomali Gaji (pegawai &gt; atasan) <small class="text-muted fs-6">5j</small></h5>
<table class="table table-bordered w-75"><tr><th>Pegawai</th><th>Gaji</th><th>Atasan</th><th>Gaji Atasan</th></tr>
<?php foreach(anomaliGaji() as $r): ?><tr class="table-danger"><td><?=e($r['nama'])?></td><td><?=rp($r['gaji'])?></td><td><?=e($r['atasan'])?></td><td><?=rp($r['gaji_atasan'])?></td></tr><?php endforeach ?></table>
<?php endif ?>
</main></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
