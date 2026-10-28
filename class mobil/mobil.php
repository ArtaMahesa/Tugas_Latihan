<?php
class Mobil{
    // method (fungsi)
    public function nyalakan ($model, $type) {
        echo "mobil $model $type dinyalakan. <br>";


    }
}
    
// membuat objek dari class mobil
$mobil1 = new mobil();

// memanggil method
$mobil1->nyalakan("tesla", "truck"); // output; mobil toyota dinyalakan
$mobil1->nyalakan("ducati", "panigale"); // output; mobil wuling dinyalakan
?>