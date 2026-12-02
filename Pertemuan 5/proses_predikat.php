<?php
require_once "Mahasiswa.php";

if($_SERVER["REQUEST_METHOD"] == 'POST') {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];

    $mhs = new Mahasiswa($nim, $nama);
    $mhs->getinfo();
    echo "<br>nilai angka: " . $nilai;
    echo "<br>Predikat Nilai: " . $mhs->getpredikat($nilai);
}