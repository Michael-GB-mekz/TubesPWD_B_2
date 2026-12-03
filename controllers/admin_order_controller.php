<?php
function admin_order_index() {
    $pesanan = orders_semua(lokasi_kasir());

    $itemPerPesanan = array();
    foreach ($pesanan as $o) {
        $itemPerPesanan[$o['id']] = orders_items($o['id']);
    }

    $data = array(
        'halamanAdmin'   => 'pesanan',
        'judul'          => 'Sales Order',
        'pesanan'        => $pesanan,
        'itemPerPesanan' => $itemPerPesanan,
        'daftarStatus'   => orders_daftar_status()
    );
    view('admin/order/index', $data, 'admin');
}

function admin_order_ubah_status() {
    $status = post('status');
    if (!in_array($status, orders_daftar_status())) {
        flash('error', 'Status tidak valid.');
        redirect('admin/pesanan');
    }
    orders_ubah_status((int)post('order_id'), $status, lokasi_kasir());
    flash('sukses', "Status antrean diperbarui menjadi '" . $status . "'!");
    redirect('admin/pesanan');
}

function admin_order_hapus() {
    $orderId = (int)post('order_id');
    orders_hapus($orderId);
    flash('sukses', 'Pesanan dihapus!');
    redirect('admin/pesanan');
}

function admin_order_riwayat() {
    $hariIni = date('Y-m-d');
    $dari = isset($_GET['dari']) ? $_GET['dari'] : $hariIni;
    $sampai = isset($_GET['sampai']) ? $_GET['sampai'] : $hariIni;
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari)) {
        $dari = $hariIni;
    }
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) {
        $sampai = $hariIni;
    }

    // Kasir hanya outletnya sendiri; admin bisa pilih semua kasir atau satu kasir
    global $akunStaf;
    $daftarKasir = array();
    foreach ($akunStaf as $staf) {
        if ($staf['role'] == 'kasir') {
            $daftarKasir[$staf['lokasi']] = $staf['nama'];
        }
    }
    $lokasi = lokasi_kasir();
    $pilihKasir = '';
    if ($lokasi === null) {
        $pilihKasir = isset($_GET['kasir']) ? $_GET['kasir'] : '';
        if (isset($daftarKasir[$pilihKasir])) {
            $lokasi = $pilihKasir;
        } else {
            $pilihKasir = '';
        }
    }

    $transaksi = orders_riwayat($lokasi, $dari, $sampai);
    $total = 0;
    foreach ($transaksi as $t) {
        $total += $t['total_bayar'];
    }

    $data = array(
        'halamanAdmin' => 'riwayat',
        'judul'        => 'Riwayat Transaksi',
        'transaksi'    => $transaksi,
        'dari'         => $dari,
        'sampai'       => $sampai,
        'total'        => $total,
        'daftarKasir'  => $daftarKasir,
        'pilihKasir'   => $pilihKasir
    );
    view('admin/order/riwayat', $data, 'admin');
}

function admin_order_struk() {
    $pesanan = orders_cari((int)(isset($_GET['id']) ? $_GET['id'] : 0));

    $boleh = $pesanan && (lokasi_kasir() === null || $pesanan['lokasi_ambil'] == lokasi_kasir());
    if (!$boleh) {
        flash('error', 'Struk tidak ditemukan.');
        redirect('admin/riwayat');
    }

    $data = array(
        'halamanAdmin' => 'riwayat',
        'judul'        => 'Struk ' . $pesanan['kode_antrean'],
        'pesanan'      => $pesanan,
        'items'        => orders_items($pesanan['id'])
    );
    view('admin/order/struk', $data, 'admin');
}
?>
