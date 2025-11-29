<?php
include 'koneksi.php';
$id = $_GET['id'];
mysqli_query($koneksi,"delete from anggota where id_anggota='$id'");

echo "<script>alert('data akan di hapus?'); window.location.href='anggota.php'</script>";
?>