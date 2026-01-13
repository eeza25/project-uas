<?php include "header5.php"; ?>
		
		<!-- Awal Page -->
		<div class="container">
		<!-- Awal baris -->
		<div class="row">
			<div class="col-md-8"><!-- Awal Kolom Pertama -->
			<div class="panel panel-default">
				<div class="panel-body">
				<h2 class="text-muted" style="color:#ffffff;"><span class="glyphicon glyphicon-list"></span> Data Barang</h2>
					<table class="table table-bordered table-hover" id="data-table">
						<thead>
						<tr>
							<th>No</th>
							<th>Nama</th>
							<th>Etalase </th>
							<th>Ukuran</th>
							<th>Harga</th>
						</tr>
						</thead>
						<?php

						include "konek.php";
						$sql=$koneksi->query("select * from barang order by id ASC");

						while($row= $sql->fetch_assoc()){
						?>
						<tr>
							<td><?php echo $row['id']?></td>
							<td><?php echo $row['nama']?></td>
							<td><?php echo $row['etalase']?></td>
							<td><?php echo $row['ukuran']?></td>
							<td><?php echo $row['harga']?></td>
						</tr>
						<?php } ?>
						</table>
				</div>
      </div>
			</div><!-- Akhir Kolom Pertama -->
			
			<div class="col-md-4"><!-- Awal kolom kedua -->
			<div class="panel panel-default">
				<div class="panel-body">
				<h2 style="text-muted"><span class="glyphicon glyphicon-tasks"></span>Info Lainnya</h2>
				<h4>Lokasi Toko</h4>
				<img src="images/Screenshot 2010-07-11 121348.png" class="img-thumbnail img-responsive">
				<p> <a href="https://maps.app.goo.gl/VT18oWDJnCCfUiEw5">
              Klik di sini untuk lihat lokasi di Google Maps
            </a><br>  <p><b>Telp:</b> 083182771857</p><br>
          <p><b>Email:</b> TokoNikeshop.com</p><br>
          <p><b>Jam Buka:</b> Kamis–Minggu: 09.00 - 23.00</p><br>
          <br><h3>Info Akun</h3><br>
          <ul> <li><a href="https://www.tiktok.com/@reezacoll?_t=ZS-8xUX0OplrbE&_r=1">TikTok</a></li>
            <li><a href="https://www.instagram.com/mreezaakbar_?igsh=MTNuNnkxeXgyM2hpMQ==">Instagram</a></li>
          </ul>
        </div>
      </div>
			</div>
      </div><!-- Akhir Kolom Kedua -->
		</div><!-- Akhir Baris -->
		</div><!--  Akhir Page -->
		<?php include "footer.php";?>