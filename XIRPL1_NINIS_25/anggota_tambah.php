<?php
include 'header.php';
?>

<div class="container">
    <br><br><br>
    <div class ="col-md-5 col-md-offset-3">
        <div class="panel">
             <div class="panel-heading">
                <h4>Tambah Anggota Baru</h4>
                </div>
            <div class="panel-body">
                <form method="POST" action="anggota_aksi.php">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" name="alamat" class="form-control" placeholder="Masukan Alamat">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" class="form-control" placeholder="Masukan Email">
                    </div>
                    <div class="form-group">
                        <label>Profil</label>
                        <input type="text" name="profil" class="form-control" placeholder="Isi Profil">
                    </div>
                    <div class="form-group">
                         <label>Status Keanggotaan</label>
                         <select name="status_keanggotaan" class="form-control">
                             <option value="Aktif">Aktif</option>
                             <option value="Nonaktif">Nonaktif</option>
                         </select>
                    </div>
                    <br>
                    <input type="submit" class="btn btn-primary" value="Simpan"></input>
                </form>
            </div>
        </div>
    </div>
</div>
