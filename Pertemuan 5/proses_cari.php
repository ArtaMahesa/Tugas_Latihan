<?php

require_once "Mahasiswa.php";

$nim = $_GET['nim'];

$mhs = new Mahasiswa("250030078", "Mahesa");
$mhs->getNamabyNIM($nim);