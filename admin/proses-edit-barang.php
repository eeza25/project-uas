<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php

include "../koneksi.php";

$id=$_POST['id'];
$nama=$_POST['nm'];
$etalase=$_POST['et'];
$ukuran=$_POST['uk'];
$harga=$_POST['hg'];

$ubah=$koneksi->query("update barang set nama='$nama', etalase='$etalase', ukuran='$ukuran', harga='$harga', gambar='' where id='$id'");

if($ubah==true){

    header("location:tampil-barang.php?pesan=editBerhasil");
} else{
    echo "Error";
}
 
?>