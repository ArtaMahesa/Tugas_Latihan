<?php

class pegawai {
    // atribut
        protected $nama, $gaji

    public function __construct($pGaji, $pNama) {
        $this->gaji = $pGaji;
        $this->nama = $pNama;
    }

    public function info_pegawai($type){
        echo "nama pegawai" . $this->nama . "<br>";
        echo "gaji pegawai" . $this->gaji;
    }

}

class manager extends pegawai {
    private $tunjangan;

    public function setTunjangan($pTunjangan)
    {
        $this->tunjangan = $pTunjangan;
    }
    public function tampilinfo()
    {
        parent::info_pegawai();
        echo "<br>";
        echo "tunjangan : " . $this->tunjangan;
        echo "<br>";
        echo "total gaji : " . ($this->gaji + $this->tunjangan);
        echo "<br>";
    }
}

