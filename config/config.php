<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAMA', 'db_caritas_d2');

$akunStaf = array(
    array('id' => -1, 'username' => 'admin', 'password' => 'admin123', 'nama' => 'Admin Caritas', 'role' => 'admin'),
    array('id' => -2, 'username' => 'kasir1', 'password' => 'kasir123', 'nama' => 'Kasir Kampus 1', 'role' => 'kasir', 'lokasi' => 'Caritas - Kampus 1 UAJY'),
    array('id' => -3, 'username' => 'kasir2', 'password' => 'kasir123', 'nama' => 'Kasir Kampus 3', 'role' => 'kasir', 'lokasi' => 'Caritas - Kampus 3 UAJY'),
    array('id' => -4, 'username' => 'kasir3', 'password' => 'kasir123', 'nama' => 'Kasir Perpustakaan Pusat', 'role' => 'kasir', 'lokasi' => 'Caritas - Perpustakaan Pusat UAJY')
);

define('FOLDER_UPLOAD', 'uploads/');

$dataLokasi = array(
    'Caritas - Kampus 1 UAJY' => array('lat' => -7.7790, 'lon' => 110.3855, 'peta' => 'Kampus 1 UAJY Mrican Yogyakarta'),
    'Caritas - Kampus 3 UAJY' => array('lat' => -7.77954, 'lon' => 110.41582, 'peta' => 'Kampus 3 UAJY Babarsari Yogyakarta'),
    'Caritas - Perpustakaan Pusat UAJY' => array('lat' => -7.78091, 'lon' => 110.41435, 'peta' => 'Perpustakaan Pusat UAJY Yogyakarta')
);
?>
