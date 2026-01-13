<?php include "header4.php"; ?>
		
		<!-- Awal Page -->
		<div class="container">
		<!-- Awal baris -->
		<div class="row">
			<div class="col-md-8"><!-- Awal Kolom Pertama -->
			<div class="panel panel-default">
				<div class="panel-body">
				<h2 style="text-muted"><span class="glyphicon glyphicon-list"></span> Contact</h2>
				<?php 

					if(@$_GET['pesan']=="inputBerhasil"){

					?>
									<div class="alert alert-success">
									Terima kasih, pesan anda sudah terkirim!
									</div>
					<?php

					}

					?>
					<form action="proses-komentar.php" method="post">
						<table class="table table-hover">
							<tr>
								<td>Nama Lengkap
								<input type="text" name="nama" class="form-control input-md" placeholder="Isikan nama anda dengan lengkap" required>
								</td>
							</tr>
							<tr>
								<td>Alamat Email
								<input type="email" name="email" class="form-control input-md" placeholder="Isikan alamat email yang masih aktif" required>
								</td>
							</tr>
							<tr>
								<td>Pesan
								<textarea name="pesan" class="form-control input-md" required> </textarea>
								</td>
							</tr>
							<tr>
								<td>
								<input type="submit" value="Kirim" class="btn btn-lg btn-info"> <input type="reset" value="Batal" class="btn btn-lg btn-warning">
								</td>
							</tr>
						</table>
					</form>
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
		
<?php include "footer.php"; ?>