<?php
include 'koneksi.php';
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$email = $_POST['email'];
$profil = $_POST['profil'];
$status_keanggotaan= $_POST['status_keanggotaan'];
mysqli_query($koneksi,"insert into anggota values('','$nama','$alamat','$email','$profil','$status_keanggotaan')");
header("location:anggota.php");
?>