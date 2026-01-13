<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

$nama=$_POST['nama'];
$etalase=$_POST['etalase'];
$ukuran=$_POST['ukuran'];
$harga=$_POST['harga'];

include "../koneksi.php";

$simpan=$koneksi->query("insert into barang(nama,etalase,ukuran,harga) 
                        values ('$nama', '$etalase', '$ukuran', '$harga')");

if($simpan==true){

    header("location:tampil-barang.php?pesan=inputBerhasil");
} else{
    echo "Error";
}




?>