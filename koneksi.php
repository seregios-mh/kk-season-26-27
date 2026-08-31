<?php
$username = "root";
$pass = "root";
$hostname = "127.0.0.1";
$db = "projek";

$koneksi = mysqli_connect($hostname,$username,$pass,$db,3306);

if (!$koneksi) { //mengecek apakah koneksi berhasil atau tidak
  die("koneksi ke database gagal: ". mysqli_connect_error());
} else {
  //echo "koneksi ke database berhasil";
  
  return $koneksi;
}
?>