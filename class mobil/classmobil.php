<?php

class kendaraan {
    //atribut
    protected $merk;
    protected $warna;

    //method
    public function __construct($pMerk, $pWarna)     
    {
        $this->merk = $pMerk;
        $this->warna = $pWarna;
    }

    public function nyalakan() 
    {
        echo $this->merk. " berwarna " . $this->warna . "dinyalakan";
    }

}

class motor extends kendaraan {
    public function bunyiKlakson(){
        echo $this->merk . " bunyi klakson motor : beep beep";
    }
}

class mobil extends kendaraan {
    public function bunyikalson(){
        echo $this->merk . " bunyi klakson mobil : tot tot";
    }
}

//object
$motor1 = new motor(" yamaha ", " biru ");
$motor1->bunyiKlakson(); 
echo "<br>";

$mobil1 = new mobil(" toyota ", " merah ");
$mobil1->bunyikalson();
echo "<br>";
$mobil1->nyalakan();