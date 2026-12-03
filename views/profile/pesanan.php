<?php
global $dataLokasi;
$subhalaman = 'pesanan';
?>
<div class="akun">
<?php require 'views/profile/_menu.php'; ?>

<div class="akun-isi">
<h2 style="margin-bottom:14px;">Pesanan Saya</h2>

<?php if (count($riwayat) == 0): ?>
<div class="white-card" style="text-align:center; padding:34px 18px;">
    <strong style="font-size:17px;">Belum ada pesanan</strong>
    <p class="muted" style="margin:8px 0 18px;">Yuk pesan kopi favoritmu sekarang.</p>
    <a href="<?php echo url('home'); ?>" class="btn-solid">Pesan Kopi Sekarang</a>
</div>
<?php else: ?>
<?php
$aktif = array();
$selesai = array();
foreach ($riwayat as $r) {
    if ($r['status'] == 'Selesai') {
        $selesai[] = $r;
    } else {
        $aktif[] = $r;
    }
}
if (count($aktif) == 0): ?>
<div class="white-card" style="text-align:center; padding:26px 18px;">
    <strong>Tidak ada pesanan yang sedang berjalan</strong>
    <p class="muted" style="margin:8px 0 14px;">Semua pesananmu sudah selesai.</p>
    <a href="<?php echo url('home'); ?>" class="btn-solid">Pesan Lagi</a>
</div>
<?php endif; ?>

<?php foreach ($aktif as $terbaru): ?>
<div class="queue-card">
    <div>Nomor Antrean</div>
    <div class="queue-code"><?php echo e($terbaru['kode_antrean']); ?></div>
    <strong>Pembayaran: <?php echo e($terbaru['metode_bayar']); ?></strong>
</div>

<div class="white-card">
    <?php
    $langkah = array(
        array('Pesanan diterima', 'Pukul ' . date('H:i', strtotime($terbaru['created_at']))),
        array('Sedang dibuat barista', 'Barista sedang menyiapkan pesananmu'),
        array('Siap diambil', 'Di ' . $terbaru['lokasi_ambil']),
        array('Selesai', 'Terima kasih sudah memesan')
    );
    $posisi = 0;
    for ($i = 0; $i < count($langkah); $i++) {
        if ($langkah[$i][0] == $terbaru['status']) {
            $posisi = $i;
        }
    }
    for ($i = 0; $i < count($langkah); $i++) {
        $kelas = '';
        $isi = $i + 1;
        if ($i <= $posisi) {
            $kelas = ' done';
            $isi = '&#10003;';
        } elseif ($i == $posisi + 1) {
            $kelas = ' active';
        }
    ?>
    <div class="step">
        <div class="step-dot<?php echo $kelas; ?>"><?php echo $isi; ?></div>
        <div>
            <strong><?php echo $langkah[$i][0]; ?></strong><br />
            <small><?php echo e($langkah[$i][1]); ?></small>
        </div>
    </div>
    <?php } ?>
</div>

<div class="white-card">
    <div class="small-title">RINGKASAN</div>
    <p><?php echo e($terbaru['rincian_item']); ?></p>
    <div class="sum-row total">
        <span>Total</span>
        <span><?php echo rupiah($terbaru['total_bayar']); ?></span>
    </div>
    <?php if ($terbaru['diskon'] > 0): ?>
    <div class="hemat-info hemat-besar">Kamu hemat <?php echo rupiah($terbaru['diskon']); ?><?php if ($terbaru['promo_nama'] != ''): ?> dengan <?php echo e($terbaru['promo_nama']); ?><?php endif; ?>.</div>
    <?php endif; ?>
    <a href="<?php echo url('pesanan/struk', array('id' => $terbaru['id'])); ?>" class="btn-full light" style="margin-top:12px;">Lihat dan Cetak Struk</a>
</div>

<?php
$kataPeta = $terbaru['lokasi_ambil'] . ' Yogyakarta';
if (isset($dataLokasi[$terbaru['lokasi_ambil']])) {
    $kataPeta = $dataLokasi[$terbaru['lokasi_ambil']]['peta'];
}
?>
<button type="button" class="btn-full caramel" onclick="tampilkanPeta('<?php echo e(addslashes($kataPeta)); ?>', '<?php echo (int)$terbaru['id']; ?>')">Lihat Lokasi Cafe Caritas</button>
<div id="boxPeta<?php echo (int)$terbaru['id']; ?>" class="white-card" style="display:none; margin-top:16px;">
    <strong><?php echo e($terbaru['lokasi_ambil']); ?></strong>
    <p class="muted">Buka setiap hari kerja, 08.00 - 16.30 WIB</p>
    <iframe id="iframePeta<?php echo (int)$terbaru['id']; ?>" title="Lokasi Caritas" style="width:100%; height:200px; border:0; border-radius:12px;"></iframe>
</div>

<?php if ($terbaru['status'] == 'Pesanan diterima'): ?>
<div class="white-card" style="margin-top:16px;">
    <div class="card-title">Ubah catatan</div>
    <form method="post" action="<?php echo url('pesanan/ubah'); ?>">
        <input type="hidden" name="order_id" value="<?php echo (int)$terbaru['id']; ?>" />
        <input type="text" name="catatan" value="<?php echo e($terbaru['catatan']); ?>" placeholder="Catatan tambahan" class="input" />
        <button type="submit" class="btn-full">Simpan</button>
    </form>
    <form method="post" action="<?php echo url('pesanan/batal'); ?>" style="margin-top:10px;">
        <input type="hidden" name="order_id" value="<?php echo (int)$terbaru['id']; ?>" />
        <button type="submit" class="btn-full danger" data-konfirm="Batalkan pesanan ini?">Batalkan Pesanan</button>
    </form>
</div>
<?php endif; ?>
<div style="height:24px;"></div>
<?php endforeach; ?>

<?php if (count($selesai) > 0): ?>
<div class="white-card" style="margin-top:16px;">
    <div class="card-title">Riwayat pesanan</div>
    <?php for ($i = 0; $i < count($selesai); $i++): ?>
    <div class="cart-line">
        <div>
            <strong><?php echo e($selesai[$i]['kode_antrean']); ?></strong>
            <small><?php echo tanggal($selesai[$i]['created_at']); ?> - <?php echo e($selesai[$i]['rincian_item']); ?></small>
        </div>
        <div style="text-align:right;">
            <div class="cell-bold"><?php echo rupiah($selesai[$i]['total_bayar']); ?></div>
            <a href="<?php echo url('pesanan/struk', array('id' => $selesai[$i]['id'])); ?>" class="btn-link-danger" style="color:#412D15;">Struk</a>
        </div>
    </div>
    <?php endfor; ?>
</div>
<?php endif; ?>
<?php endif; ?>
</div>
</div>
