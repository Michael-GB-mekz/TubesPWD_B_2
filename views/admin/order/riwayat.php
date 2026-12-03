<div class="white-card">
    <form method="get" action="<?php echo url('admin/riwayat'); ?>" class="inline-form">
        <input type="hidden" name="r" value="admin/riwayat" />
        <label class="check-label">Dari <input type="date" name="dari" value="<?php echo e($dari); ?>" class="input-price" style="width:auto;" /></label>
        <label class="check-label">Sampai <input type="date" name="sampai" value="<?php echo e($sampai); ?>" class="input-price" style="width:auto;" /></label>
        <?php if (lokasi_kasir() === null): ?>
        <label class="check-label">Kasir
            <select name="kasir" class="select-sm">
                <option value="">Semua kasir</option>
                <?php foreach ($daftarKasir as $lokasiKasir => $namaKasir): ?>
                <option value="<?php echo e($lokasiKasir); ?>"<?php if ($pilihKasir == $lokasiKasir) echo ' selected="selected"'; ?>><?php echo e($namaKasir); ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php endif; ?>
        <button type="submit" class="btn-sm dark">Tampilkan</button>
    </form>
    <p class="muted" style="margin-top:10px;">
        <?php if (lokasi_kasir() !== null): ?>
        Riwayat kasir outlet: <strong><?php echo e(lokasi_kasir()); ?></strong>
        <?php elseif ($pilihKasir != ''): ?>
        Riwayat: <strong><?php echo e($daftarKasir[$pilihKasir]); ?></strong> (<?php echo e($pilihKasir); ?>)
        <?php else: ?>
        Riwayat: <strong>semua kasir</strong>
        <?php endif; ?>
    </p>
</div>

<div class="white-card table-wrap">
    <div class="card-title"><?php echo count($transaksi); ?> transaksi, total <?php echo rupiah($total); ?></div>
    <?php if (count($transaksi) == 0): ?>
    <p class="muted">Belum ada transaksi pada rentang tanggal ini.</p>
    <?php else: ?>
    <table class="tbl">
        <tr>
            <th>Antrean</th>
            <th>Waktu</th>
            <th>Pemesan</th>
            <th>Pesanan</th>
            <th>Total</th>
            <th>Status</th>
            <th></th>
        </tr>
        <?php foreach ($transaksi as $t): ?>
        <tr>
            <td class="cell-queue"><?php echo e($t['kode_antrean']); ?></td>
            <td><?php echo tanggal($t['created_at']); ?><br /><small><?php echo date('H:i', strtotime($t['created_at'])); ?></small></td>
            <td><?php echo e($t['nama_pemesan']); ?></td>
            <td><?php echo e($t['rincian_item']); ?></td>
            <td class="cell-bold"><?php echo rupiah($t['total_bayar']); ?><br /><small class="muted"><?php echo e($t['metode_bayar']); ?></small></td>
            <td><?php echo e($t['status']); ?></td>
            <td><a href="<?php echo url('admin/riwayat/struk', array('id' => $t['id'])); ?>" class="btn-link-danger" style="color:#412D15;">Struk</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <?php endif; ?>
</div>
