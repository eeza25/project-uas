<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menu Belanja - Toko Nike Reezaboy</title>

  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      padding-top: 60px;
      background: #1a1a1a;
      color: #fff;
      background-size: cover;
      background-attachment: fixed;
    }
    .product-card {
      background: #232323;
      padding: 12px;
      border-radius: 8px;
      margin-bottom: 20px;
      min-height: 320px;
    }
    .product-card img { border-radius: 6px; max-height:200px; width:100%; object-fit:cover; }
    .product-title { font-size:18px; margin-top:8px; font-weight:700; }
    .product-meta { font-size:13px; color:#d1d1d1; margin-bottom:6px; }
    .price { font-size:16px; font-weight:700; margin-top:8px; }
    .btn-small { padding:6px 10px; font-size:13px; }
    .container { max-width:1200px; }
    <style>
/* BACKGROUND & TEKS */
body {
	background: #1a1a1a;
	color: #e6e6e6;
	padding-top: 60px;
}

/* PANEL / CARD */
.panel, .well, .product-card {
	background: #252525 !important;
	border: 1px solid #333 !important;
	color: #fff;
}

/* TABEL */
table, th, td {
	color: #fff !important;
	background: #262626 !important;
	border-color: #444 !important;
}

/* INPUT FORM */
input, textarea, select {
	background: #2e2e2e !important;
	border: 1px solid #555 !important;
	color: #fff !important;
}

/* NAVBAR DARK FIX */
.navbar-inverse {
	background-color: #111 !important;
	border-color: #000 !important;
}

.navbar-inverse .navbar-nav>li>a {
	color: #fff !important;
}

.navbar-inverse .navbar-nav>li.active>a {
	background: #333 !important;
	color: #fff !important;
}

.navbar-inverse .navbar-brand {
	color: #fff !important;
}

/* LINK */
a { color: #68a8ff; }
a:hover { color: #8bbaff; }

/* IMG */
img {
	border-radius: 8px;
}

/* FOOTER */
footer {
	background: #111;
	color: #ccc;
	padding: 25px;
	margin-top: 40px;
}

footer a { color: #aaa; }
footer a:hover { color: #fff; }
</style>

  </style>
</head>
<body>

<nav class="navbar navbar-inverse navbar-fixed-top">
  <div class="container">
    <div class="navbar-header">
      <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
              data-target="#bs-nav"><span class="sr-only">Toggle Nav</span>
        <span class="icon-bar"></span><span class="icon-bar"></span><span class="icon-bar"></span>
      </button>
      <a class="navbar-brand" href="index.html" style="color:#fff;">Toko Nike Reezaboy</a>
    </div>
    <div class="collapse navbar-collapse" id="bs-nav">
      <ul class="nav navbar-nav navbar-right">
        <li><a href="index.php" style="color:#ddd;">Home</a></li>
        <li><a href="tentang.php" style="color:#ddd;">Tentang Kami</a></li>
        <li class="active"><a href="menu.php" style="color:#fff;">Menu Belanja</a></li>
        <li><a href="kontak.php" style="color:#ddd;">Contact</a></li>
        <li><a href="barang.php" style="color:#ddd;">Data Barang</a></li>
        <li>
							<a href="login.php"><span class="glyphicon glyphicon-lock"></span> Login</a>
						</li>
      </ul>
    </div>
  </div>
</nav>