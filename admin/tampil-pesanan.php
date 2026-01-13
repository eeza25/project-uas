<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header2.php"; ?>
<div class="container">
    <div class="row">
        <div class="col-md-12">
        <h1>Data Pemesanan</h1>

        <table  class="table table-bordered table-hover" id="data-table">
        <thead>
            <tr>
                <th>NO</th><th>Produk</th><th>Harga</th><th>Nama</th>
                <th>No Hp/Wa</th><th>Alamat</th><th>SIZE</th>
                
            </tr> 
        </thead> 
        <tbody>
        <?php

        include "../koneksi.php";
        $sql=$koneksi->query("select * from memesan order by no ASC");
        while($row= $sql->fetch_assoc()){
        ?>

            <tr>
                <td><?php echo $row['no']?></td>
                <td><?php echo $row['produk']?></td>
                <td><?php echo $row['harga']?></td>
                <td><?php echo $row['nama']?></td>
                <td><?php echo $row['nohp']?></td>
                <td><?php echo $row['alamat']?></td>
                <td><?php echo $row['size']?></td>
            </tr>

        <?php    
        }
        ?>
        </tbody>
        </table>
        </div>
    </div>
</div>


<?php include "footer.php";?>