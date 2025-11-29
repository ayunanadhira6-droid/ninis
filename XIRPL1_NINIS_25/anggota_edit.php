<?php
include 'header.php';
?>

<div class="container">
    <br><br><br>
    <div class ="col-md-5 col-md-offset-3">
        <div class="panel">
             <div class="panel-heading">
                <h4>EDIT Pelanggan </h4>
                </div>
            <div class="panel-body">

                        <?php
                        include 'koneksi.php';
                        $id = $_GET['id'];
                        $data = mysqli_query($koneksi,"select * from anggota where id_anggota='$id'");
                         while($d=mysqli_fetch_array($data)){
                            ?>
                            
                    <form method="POST" action="anggota_update.php">
                    <div class="form-group">
                        <input type="hidden" name="id" value=" <?php echo $d['id_anggota'];?>">
                    <div class="form-group">
                        <label>Nama</label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama"  value="<?php echo $d['nama'];?>">
                    </div>
                    <div class="form-group">
                        <label>Alamat</label>
                        <input type="text" name="alamat" class="form-control" placeholder="Masukan Alamat" value="<?php echo $d['alamat'];?>">
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" class="form-control" placeholder="Masukan Email" value="<?php echo $d['email'];?>">
                    </div>
                    <div class="form-group">
                        <label>Profil</label>
                        <input type="text" name="profil" class="form-control" placeholder="Isi Profil" value="<?php echo $d['profil'];?>">
                    </div>
                    <div class="form-group">
                        <label>Status Keanggotaan</label>
                        <select name="status_keanggotaan" class="form-control">
                             <option value="Aktif" <?php if($d['status_keanggotaan'] == "Aktif"){ echo "selected"; } ?>>Aktif</option>
                             <option value="Nonaktif" <?php if($d['status_keanggotaan'] == "Nonaktif"){ echo "selected"; } ?>>Nonaktif</option>
                        </select>
                    </div>
                   <br>
                    <input type="submit" class="btn btn-primary" value="Simpan"></input>
                </form>
                    <?php
                    }
                    ?>
            </div>
        </div>
    </div>
</div>
