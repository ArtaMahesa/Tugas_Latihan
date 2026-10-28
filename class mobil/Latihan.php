<?php

class HitungNilai {
    //method untuk menghitung nilai rata-rata
    public function getNilaiRataRata($tugas, $kuis, $uts, $uas) {
        $nrata = ($tugas + $kuis + $uts + $uas)/ 4;
        return $nrata;
    }
}
//objek dari class HitungNilai
$nilai = new HitungNilai();

echo "Nilai rata-rata: " . $nilai->getNilaiRataRata(80, 90, 85, 95); // output: Nilai rata-rata: 87.5