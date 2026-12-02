<?php

class Mahasiswa {
    private $nim, $nama;
    
    public function __construct($nim, $nama ) 
    {
        $this->nim = $nim;
        $this->nama = $nama;
    }

    public function getNamabyNIM($nim) {
        if($nim == $this->nim) {
            echo $this->nim . "<br>Nama : " . $this->nama;
        } else {
            echo "NIM tidak ditemukan";
        }
    }

public function getpredikat($nilai) {
    if($nilai >= 80) {
        return "A";
    } elseif($nilai >= 70) {
        return "B";
    } else if($nilai >= 60) {
        return "C";
    } else if($nilai >= 50) {
        return "D";
    } else if($nilai < 45) {
        return "E";
    } else {
        return "Nilai tidak valid";
    }
}
public function getinfo() 
{
    echo "NIM: " . $this->nim . "<br>" . "Nama: " . $this->nama . "<br>";
}

}