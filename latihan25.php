<?php
// function untuk menghitung luas persegi panjang
function luasPersegiPanjang($panjang, $lebar) {
    return $panjang * $lebar;
}

// nilai panjang dan lebar
$panjang = 8;
$lebar = 4;

// memanggil function
$hasil = luasPersegiPanjang($panjang, $lebar);

// menampilkan hasil
echo "Luas Persegi Panjang = " . $hasil;
?>