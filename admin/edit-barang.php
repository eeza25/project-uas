<?php
  session_start();
  if (empty($_SESSION['user_id'])){
    header("location:../login.php");
  }
?>
<?php include "header.php"; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <form action="proses-edit-barang.php" method="POST">
                <?php
                $id=$_GET['id'];
                include "../koneksi.php";
                $tampil=$koneksi->query("select * from barang where id='$id'");
                $row=$tampil->fetch_assoc();
                ?>
                <div class="form-group">
                        <label for="nm">NAMA</label>
                        <input type="hidden" name="id" value="<?php echo $row['id']?>" class="form-control">
                        <input type="text" name="nm" value="<?php echo $row['nama']?>" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="et">Etalase</label>
                        <input type="text" name="et" value="<?php echo $row['etalase']?>" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="uk">Ukuran</label>
                        <input type="text" name="uk" value="<?php echo $row['ukuran']?>" class="form-control">
                    </div>
                    <div class="form-group">
                        <label for="hg">Harga</label>
                        <input type="text" name="hg" value="<?php echo $row['harga']?>" class="form-control">
                    </div>
                
                    <input type="submit" name="kirim" value="UBAH" class="btn btn-info">
                    <input type="reset" name="kosongkan" value="Kosongkan" class="btn btn-danger">
                </form>
            </div>
        </div>
    </div>
 
<?php include "footer.php";?>