
<?php

include "koneksi.php";
$produk = $koneksi->real_escape_string($_POST['produk']); 
$harga = $koneksi->real_escape_string($_POST['harga']); 
$nama = $koneksi->real_escape_string($_POST['nama']); 
$nohp = $koneksi->real_escape_string($_POST['nohp']); 
$alamat = $koneksi->real_escape_string($_POST['alamat']); 
$size = $koneksi->real_escape_string($_POST['size']); 


$simpan=$koneksi->query("insert into memesan(produk,harga,nama,nohp,alamat,size) 
                        values ('$produk', '$harga', '$nama','$nohp', '$alamat', '$size')");

if($simpan==true){

    header("location:menu.php?pesan=inputBerhasil");
} else{
    echo "Error";
}

?>