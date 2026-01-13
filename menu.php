<?php include "header.php"; ?>
		
		
<div class="container">
  <h2 style="margin:18px 0 30px; text-align:center;">Menu Belanja</h2>
  <?php 

					if(@$_GET['pesan']=="inputBerhasil"){

					?>
									<div class="alert alert-success">
									Terima kasih, pesanan anda sudah terkirim!
									</div>
					<?php

					}

					?>

  <div class="row">

    <div class="col-md-3">
      <div class="product-card">
        <img src="images/sepatu/Air-Jordan1 signature.jpg" alt="Air Jordan 1 Signature">
        <div class="product-title">Air Jordan 1 Signature</div>
        <div class="product-meta">Etalase 1 • Size: 39-42</div>
        <div class="product-meta">Material: Kulit asli</div>
        <div class="price">Rp. 3,000,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal1">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal1">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/sepatu/nike sbdunk orange.jpg" alt="Nike SB Dunk Orange">
        <div class="product-title">Nike SB Dunk Orange</div>
        <div class="product-meta">Etalase 2 • Size: 38-43</div>
        <div class="product-meta">Material: Nubuck</div>
        <div class="price">Rp. 4,000,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal2">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal2">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/sepatu/air-jordan VIII.jpg" alt="Air Jordan VIII">
        <div class="product-title">Air Jordan VIII</div>
        <div class="product-meta">Etalase 3 • Size: 40-44</div>
        <div class="product-meta">Material: Nubuck + mesh</div>
        <div class="price">Rp. 5,000,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal3">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal3">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/sepatu/nike jordan 1low white red black.jpg" alt="Nike Jordan 1 Low WRB">
        <div class="product-title">Nike Jordan 1 Low WRB</div>
        <div class="product-meta">Etalase 4 • Size: 39-43</div>
        <div class="product-meta">Material: Kulit/suede/canvas</div>
        <div class="price">Rp. 3,200,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal4">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal4">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/sepatu/jordan 1 low.jpg" alt="Jordan 1 Low">
        <div class="product-title">Jordan 1 Low</div>
        <div class="product-meta">Etalase 5 • Size: 38-40</div>
        <div class="product-meta">Material: Leather/suede</div>
        <div class="price">Rp. 2,450,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal5">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal5">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/sepatu/nike AJ1 light pink.jpg" alt="Nike AJ1 Light Pink">
        <div class="product-title">Nike AJ1 Light Pink</div>
        <div class="product-meta">Etalase 6 • Size: 39-42</div>
        <div class="product-meta">Material: Kulit & sintetis</div>
        <div class="price">Rp. 7,000,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal6">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal6">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/sepatu/jordan 1 high.jpg" alt="Jordan 1 High">
        <div class="product-title">Jordan 1 High</div>
        <div class="product-meta">Etalase 7 • Size: 40-42</div>
        <div class="product-meta">Material: Full-grain leather</div>
        <div class="price">Rp. 7,000,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal7">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal7">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/sepatu/Nike Air Max 90 Duck Camo.jpg" alt="Nike Air Max 90 Duck Camo">
        <div class="product-title">Nike Air Max 90 Duck Camo</div>
        <div class="product-meta">Etalase 8 • Size: 41-44</div>
        <div class="product-meta">Material: Mesh breathable</div>
        <div class="price">Rp. 2,100,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal8">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal8">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-6">
      <div class="product-card">
        <img src="images/baju/nike hoodie pink.jpg" alt="Nike Hoodie Pink">
        <div class="product-title">Nike Hoodie Pink</div>
        <div class="product-meta">Etalase 9 • Size: S-XXL</div>
        <div class="product-meta">Material: 80% Cotton/20% Polyester</div>
        <div class="price">Rp. 300,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal9">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal9">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/baju/nike hoodie Blue.jpg" alt="Nike Hoodie Blue">
        <div class="product-title">Nike Hoodie Blue</div>
        <div class="product-meta">Etalase 10 • Size: S-XXL</div>
        <div class="product-meta">Material: 80% Cotton/20% Polyester</div>
        <div class="price">Rp. 400,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal10">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal10">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/baju/nike hoodie green .jpg" alt="Nike Hoodie Green">
        <div class="product-title">Nike Hoodie Green</div>
        <div class="product-meta">Etalase 11 • Size: S-XXL</div>
        <div class="product-meta">Material: 80% Cotton/20% Polyester</div>
        <div class="price">Rp. 350,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal11">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal11">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/baju/nike hoodie mens soccer.jpg" alt="Nike Hoodie Mens Soccer">
        <div class="product-title">Nike Hoodie Mens Soccer</div>
        <div class="product-meta">Etalase 12 • Size: S-XXL</div>
        <div class="product-meta">Material: 100% Polyester</div>
        <div class="price">Rp. 800,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal12">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal12">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/baju/nike hoodie White Sportswear Futura.jpg" alt="Nike Hoodie White Futura">
        <div class="product-title">Nike Hoodie White Futura</div>
        <div class="product-meta">Etalase 13 • Size: S-XXL</div>
        <div class="product-meta">Material: 80% Cotton/20% Polyester</div>
        <div class="price">Rp. 470,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal13">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal13">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-6">
      <div class="product-card">
        <img src="images/baju/nike sweater white.jpg" alt="Nike Sweater White">
        <div class="product-title">Nike Sweater White</div>
        <div class="product-meta">Etalase 14 • Size: S-XXL</div>
        <div class="product-meta">Material: 80% Cotton/20% Polyester</div>
        <div class="price">Rp. 200,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal14">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal14">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/baju/nike sweater clb rattan.jpg" alt="Nike Sweater CLB Rattan">
        <div class="product-title">Nike Sweater CLB Rattan</div>
        <div class="product-meta">Etalase 15 • Size: S-XXL</div>
        <div class="product-meta">Material: 80% Cotton/20% Polyester</div>
        <div class="price">Rp. 240,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal15">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal15">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/baju/nike sweater earth.jpg" alt="Nike Sweater Earth">
        <div class="product-title">Nike Sweater Earth</div>
        <div class="product-meta">Etalase 16 • Size: S-XXL</div>
        <div class="product-meta">Material: Brushed fleece</div>
        <div class="price">Rp. 600,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal16">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal16">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/baju/nike sweater white supreme.jpg" alt="Nike Sweater White Supreme">
        <div class="product-title">Nike Sweater White Supreme</div>
        <div class="product-meta">Etalase 17 • Size: S-XXL</div>
        <div class="product-meta">Material: 100% Acrylic Knit</div>
        <div class="price">Rp. 1,000,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal17">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal17">Detail</button>
        </div>
      </div>
    </div>
    
    <div class="col-md-3">
      <div class="product-card">
        <img src="images/baju/nike sweater swoosh.jpg" alt="Nike Sweater Swoosh">
        <div class="product-title">Nike Sweater Swoosh</div>
        <div class="product-meta">Etalase 18 • Size: S-XXL</div>
        <div class="product-meta">Material: 80% Cotton/20% Polyester</div>
        <div class="price">Rp. 550,000</div>
        <div style="margin-top:10px;">
          <button class="btn btn-danger btn-small" data-toggle="modal" data-target="#modal18">Beli</button>
          <button class="btn btn-default btn-small" data-toggle="modal" data-target="#modal18">Detail</button>
        </div>
      </div>
    </div>
    
  </div> <!-- row -->
</div> <!-- container -->

<!-- Modals (1..18) -->

<div class="modal fade" id="modal1" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Air Jordan 1 Signature</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/sepatu/Air-Jordan1 signature.jpg" class="img-responsive img-thumbnail" alt="Air Jordan 1 Signature">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 1</p>
          <p><strong>Material:</strong> Kulit asli</p>
          <p><strong>Harga:</strong> Rp 3,000,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Air Jordan 1 Signature">
            <input type="hidden" name="harga" value="3000000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>39</option><option>40</option><option>41</option><option>42</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal2" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike SB Dunk Orange</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/sepatu/nike sbdunk orange.jpg" class="img-responsive img-thumbnail" alt="Nike SB Dunk Orange">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 2</p>
          <p><strong>Material:</strong> Nubuck</p>
          <p><strong>Harga:</strong> Rp 4,000,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike SB Dunk Orange">
            <input type="hidden" name="harga" value="4000000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>38</option><option>39</option><option>40</option><option>41</option><option>42</option><option>43</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal3" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Air Jordan VIII</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/sepatu/air-jordan VIII.jpg" class="img-responsive img-thumbnail" alt="Air Jordan VIII">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 3</p>
          <p><strong>Material:</strong> Nubuck + mesh</p>
          <p><strong>Harga:</strong> Rp 5,000,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Air Jordan VIII">
            <input type="hidden" name="harga" value="5000000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>40</option><option>41</option><option>42</option><option>43</option><option>44</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal4" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Jordan 1 Low WRB</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/sepatu/nike jordan 1low white red black.jpg" class="img-responsive img-thumbnail" alt="Nike Jordan 1 Low WRB">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 4</p>
          <p><strong>Material:</strong> Kulit/suede/canvas</p>
          <p><strong>Harga:</strong> Rp 3,200,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Jordan 1 Low WRB">
            <input type="hidden" name="harga" value="3200000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>39</option><option>40</option><option>41</option><option>42</option><option>43</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal5" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Jordan 1 Low</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/sepatu/jordan 1 low.jpg" class="img-responsive img-thumbnail" alt="Jordan 1 Low">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 5</p>
          <p><strong>Material:</strong> Leather/suede</p>
          <p><strong>Harga:</strong> Rp 2,450,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Jordan 1 Low">
            <input type="hidden" name="harga" value="2450000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>38</option><option>39</option><option>40</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal6" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike AJ1 Light Pink</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/sepatu/nike AJ1 light pink.jpg" class="img-responsive img-thumbnail" alt="Nike AJ1 Light Pink">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 6</p>
          <p><strong>Material:</strong> Kulit & sintetis</p>
          <p><strong>Harga:</strong> Rp 7,000,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike AJ1 Light Pink">
            <input type="hidden" name="harga" value="7000000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>39</option><option>40</option><option>41</option><option>42</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal7" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Jordan 1 High</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/sepatu/jordan 1 high.jpg" class="img-responsive img-thumbnail" alt="Jordan 1 High">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 7</p>
          <p><strong>Material:</strong> Full-grain leather</p>
          <p><strong>Harga:</strong> Rp 7,000,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Jordan 1 High">
            <input type="hidden" name="harga" value="7000000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>40</option><option>41</option><option>42</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal8" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Air Max 90 Duck Camo</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/sepatu/Nike Air Max 90 Duck Camo.jpg" class="img-responsive img-thumbnail" alt="Nike Air Max 90 Duck Camo">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 8</p>
          <p><strong>Material:</strong> Mesh breathable</p>
          <p><strong>Harga:</strong> Rp 2,100,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Air Max 90 Duck Camo">
            <input type="hidden" name="harga" value="2100000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>41</option><option>42</option><option>43</option><option>44</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal9" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Hoodie Pink</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike hoodie pink.jpg" class="img-responsive img-thumbnail" alt="Nike Hoodie Pink">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 9</p>
          <p><strong>Material:</strong> 80% Cotton/20% Polyester</p>
          <p><strong>Harga:</strong> Rp 300,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Hoodie Pink">
            <input type="hidden" name="harga" value="300000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal10" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Hoodie Blue</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike hoodie Blue.jpg" class="img-responsive img-thumbnail" alt="Nike Hoodie Blue">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 10</p>
          <p><strong>Material:</strong> 80% Cotton/20% Polyester</p>
          <p><strong>Harga:</strong> Rp 400,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Hoodie Blue">
            <input type="hidden" name="harga" value="400000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal11" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Hoodie Green</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike hoodie green .jpg" class="img-responsive img-thumbnail" alt="Nike Hoodie Green">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 11</p>
          <p><strong>Material:</strong> 80% Cotton/20% Polyester</p>
          <p><strong>Harga:</strong> Rp 350,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Hoodie Green">
            <input type="hidden" name="harga" value="350000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal12" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Hoodie Mens Soccer</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike hoodie mens soccer.jpg" class="img-responsive img-thumbnail" alt="Nike Hoodie Mens Soccer">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 12</p>
          <p><strong>Material:</strong> 100% Polyester</p>
          <p><strong>Harga:</strong> Rp 800,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Hoodie Mens Soccer">
            <input type="hidden" name="harga" value="800000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal13" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Hoodie White Futura</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike hoodie White Sportswear Futura.jpg" class="img-responsive img-thumbnail" alt="Nike Hoodie White Futura">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 13</p>
          <p><strong>Material:</strong> 80% Cotton/20% Polyester</p>
          <p><strong>Harga:</strong> Rp 470,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Hoodie White Futura">
            <input type="hidden" name="harga" value="470000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal14" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Sweater White</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike sweater white.jpg" class="img-responsive img-thumbnail" alt="Nike Sweater White">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 14</p>
          <p><strong>Material:</strong> 80% Cotton/20% Polyester</p>
          <p><strong>Harga:</strong> Rp 200,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Sweater White">
            <input type="hidden" name="harga" value="200000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal15" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Sweater CLB Rattan</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike sweater clb rattan.jpg" class="img-responsive img-thumbnail" alt="Nike Sweater CLB Rattan">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 15</p>
          <p><strong>Material:</strong> 80% Cotton/20% Polyester</p>
          <p><strong>Harga:</strong> Rp 240,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Sweater CLB Rattan">
            <input type="hidden" name="harga" value="240000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal16" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Sweater Earth</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike sweater earth.jpg" class="img-responsive img-thumbnail" alt="Nike Sweater Earth">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 16</p>
          <p><strong>Material:</strong> Brushed fleece</p>
          <p><strong>Harga:</strong> Rp 600,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Sweater Earth">
            <input type="hidden" name="harga" value="600000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal17" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Sweater White Supreme</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike sweater white supreme.jpg" class="img-responsive img-thumbnail" alt="Nike Sweater White Supreme">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 17</p>
          <p><strong>Material:</strong> 100% Acrylic Knit</p>
          <p><strong>Harga:</strong> Rp 1,000,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Sweater White Supreme">
            <input type="hidden" name="harga" value="1000000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

<div class="modal fade" id="modal18" tabindex="-1" role="dialog">
  <div class="modal-dialog"><div class="modal-content">
    <div class="modal-header" style="background:#111;color:#fff;">
      <button type="button" class="close" data-dismiss="modal" style="color:#fff;">&times;</button>
      <h4 class="modal-title">Nike Sweater Swoosh</h4>
    </div>
    <div class="modal-body" style="background:#222;color:#fff;">
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <div style="flex:1 1 240px;min-width:200px;">
          <img src="images/baju/nike sweater swoosh.jpg" class="img-responsive img-thumbnail" alt="Nike Sweater Swoosh">
        </div>
        <div style="flex:2 1 320px;min-width:260px;">
          <p><strong>Etalase:</strong> Etalase 18</p>
          <p><strong>Material:</strong> 80% Cotton/20% Polyester</p>
          <p><strong>Harga:</strong> Rp 550,000</p>
          <form action="proses-pesan.php" method="POST">
            <input type="hidden" name="produk" value="Nike Sweater Swoosh">
            <input type="hidden" name="harga" value="550000">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="form-group">
              <label>No HP</label>
              <input type="text" name="nohp" class="form-control" required>
            </div>
            <div class="form-group">
              <label>Alamat Lengkap</label>
              <textarea name="alamat" class="form-control" required></textarea>
            </div>
            <div class="form-group">
              <label>Pilih Size</label>
              <select name="size" class="form-control" required>
                <option value="">-- Pilih Size --</option>
                <option>S-XXL</option>
              </select>
            </div>
            <button type="submit" class="btn btn-success btn-block">Kirim Pesanan</button>
          </form>
        </div>
      </div>
    </div>
    <div class="modal-footer" style="background:#111;">
      <button type="button" class="btn btn-default" data-dismiss="modal">Tutup</button>
    </div>
  </div></div>
</div>

		
<?php include "footer.php"; ?>