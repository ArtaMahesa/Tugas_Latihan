<?php

class mobil {
    // atribut
    public function __construct()
    {
        $this->odoMtr = 100;
    }

    public function nyalakan($type){
        return "mobil $type berjalan" . $this->odoMtr;
    }
}

$mobil1 = new mobil();
echo $mobil1->nyalakan("tesla", "truck");