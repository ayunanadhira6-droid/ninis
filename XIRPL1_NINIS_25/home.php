<?php
include 'header.php';
include 'koneksi.php';
?>

<div class="container">
    <div class="alert alert-info text-center">
        <h4 style="margin-bottom: 0px;"> <b> Selamat Datang!</b> Sistem Informasi Anggota</h4>
    </div>
<div class="panel">
    <div class="panel-heading">
        <h4>Dashboard</h4>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-3">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h1>
                            <i class="glyphicon glyphicon-user"></i>
                            <span class="pull-right">
                                <?php
                                     $anggota=mysqli_query($koneksi, "select *from anggota");
                                     echo mysqli_num_rows($anggota);
                                ?>
                                </span>
                        </h1>
                        jumlah Anggota
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="panel panel-success">
                    <div class="panel-heading">
                        <h1>
                        <i class="glyphicon glyphicon-ok"></i>
                        <span class="pull-right">
                                <?php
                                     $proses=mysqli_query($koneksi, "select *from anggota where status_keanggotaan='Aktif'");
                                     echo mysqli_num_rows($proses);
                                ?>
                                </span>
                        </h1>
                        Jumlah Anggota Aktif
                    </div>
                </div>
            </div>

             <div class="col-md-3">
                <div class="panel panel-danger">
                    <div class="panel-heading">
                        <h1>
                            <i class="glyphicon glyphicon-remove"></i>
                            <span class="pull-right">
                                <?php
                                     $proses=mysqli_query($koneksi, "select *from anggota where status_keanggotaan='Nonaktif'");
                                     echo mysqli_num_rows($proses);
                                ?>
                                </span>
                        </h1>
                        jumlah Anggota Nonaktif
                    </div>
                </div>
            </div>

</div>
</div>
</div>
    <div class="panel">
<div class="panel-heading">
    <h4>Riwayat Anggota Terkini</h4>
</div>

<div class="panel-body">
    <table class="table table-bordered table-striped">
        <tr>
            <th width="1%">No</th>
            <th>ID Anggota</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Email</th>
            <th>Profil</th>
            <th>Status Keanggotaan</th>
            <th>opsi</th>
        </tr>

      
      <?php
$data = mysqli_query($koneksi, "select *from anggota");
$no = 1;
while ($d=mysqli_fetch_array($data)){
    ?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['id_anggota']; ?></td>
        <td><?php echo $d['nama']; ?></td>
        <td><?php echo $d['alamat']; ?></td>
        <td><?php echo $d['email']; ?></td>
        <td><?php echo $d['profil']; ?></td>
       <td>
    <?php
    if ($d['status_keanggotaan']=='Aktif'){
        echo "<div class='label label-success'>Aktif</div>";
    }elseif ($d['status_keanggotaan']=='Nonaktif'){
        echo"<div class='label label-danger'>Nonaktif</div>";
    }
    ?>
    </td>
        <td>
            <a href="anggota.php?id=<?php echo $d['id_anggota']; ?>" class="btn btn-sm btn-warning">invoice</a>
            <a href="anggota_edit.php?id=<?php echo $d['id_anggota']; ?>" class="btn btn-sm btn-info">Edit</a>
            <a href="anggota_hapus.php?id=<?php echo $d['id_anggota']; ?>" class="btn btn-sm btn-danger">Hapus</a>
        </td>
</tr>
<?php
}
?>



    </table>
</div>
</div>
</div>

        </div>