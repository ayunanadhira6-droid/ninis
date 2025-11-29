<?php
include 'koneksi.php';

$id = $_POST['id'];
$nama = $_POST['nama'];
$alamat = $_POST['alamat'];
$email = $_POST['email'];
$profil = $_POST['profil'];
$status_keanggotaan = $_POST['status_keanggotaan'];

mysqli_query($koneksi,"update anggota set nama='$nama', alamat='$alamat', email='$email', profil='$profil', status_keanggotaan='$status_keanggotaan' where id_anggota='$id'");

echo "<script>alert('Data Telah Diubah'); window.location.href='anggota.php'</script>";
?>