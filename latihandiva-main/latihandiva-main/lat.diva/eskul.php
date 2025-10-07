<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./vendor/bs/bs.min.css">
    <link rel="stylesheet" href="style.css">
    <title>SMKN 4 TASIKMALAYA</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary rounded-4 shadow p-3 mb-5 bg-body rounded sticky-top">
        <div class="container">
            <a class="navbar-brand"><img src="logo smkn.png" width="15%" height="..."><b>SMKN 4
                    TASIKMALAYA</b></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 ">
                    <li class="nav-item">
                        <a class="nav-link text" href="index.php">Beranda</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Profil
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="identitas.php">Identitas Sekolah</a></li>
                            <li><a class="dropdown-item" href="sejarah.php">Sejarah</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="visi&misi.php">Visi & Misi</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link " href="eskul.php">Ekstrakurikuler</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="galeri.php">Galeri</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <!-- TUTUP NAV -->

    <!-- SECTION ESKUL -->
    <h3 class="my-3 text-center"><b>Ekstrakurikuler</b>
    
</h3>

<div class="container">
    <div class="row">
        <?php 
            $eskul = [  
                [ "gambar" => "pks.jpg", "nama" => "PKS" ],
                [ "gambar" => "basket.jpg", "nama" => "BSKT" ],
                [ "gambar" => "paskibra.jpg", "nama" => "PASKIBRA" ],
                [ "gambar" => "pramuka.jpg", "nama" => "PRAMUKA" ],
                [ "gambar" => "pmr.jpg", "nama" => "PMR" ],
                [ "gambar" => "sfr.jpg", "nama" => "SAFETY RIDING" ],
                [ "gambar" => "futsal.jpg", "nama" => "FUTSAL" ],
                 [ "gambar" => "voli.jpg", "nama" => "VOLI" ],
               
               
            ]; 
            foreach ($eskul as $item) { ?>
                <div class="col-lg-3">
                    <div class="card m-3">
                        <div class="card-header d-flex justify-content-center">
                            <img src="<?= $item["gambar"] ?>" alt="" width="200" height="200">
                        </div>
                        <div class="card-body">
                            <h4 class="text-center"><?= $item["nama"] ?></h4>
                        </div>
                    </div>
                </div>
        <?php } ?>
    </div>
</div>
<!-- TUTUP SECTION ESKUL -->

     <!-- FOOTER -->
  <footer class="bg-secondary text-light pt-5 pb-3">
    <div class="container">
      <div class="row">
        <!-- Alamat Sekolah -->
        <div class="col-md-3 mb-4">
          <h5>Alamat Sekolah</h5>
          <address class="mb-2">
            SMKN Negeri 4 Tasikmalaya<br />
            Jl. Depok, Sukamenak,<br />
            Purbaratu, Kota Tasikmalaya,<br />
            Jawa Barat 46196<br />
            <abbr title="Telepon">Tel:</abbr> (0265) 123456
          </address>
          <a href="https://www.google.com/maps/search/?api=1&query=SMKN+4+Tasikmalaya" target="_blank" rel="noopener" class="btn btn-sm btn-outline-light">Lihat di Google Maps</a>
        </div>

        <!-- Peta Google Maps -->
        <div class="col-md-3 mb-4">
          <h5>Lokasi Kami</h5>
          <div class="ratio ratio-4x3 rounded overflow-hidden">
            <iframe
              src="https://www.google.com/maps?q=SMKN%204%20Tasikmalaya&output=embed"
              style="border:0;"
              allowfullscreen=""
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>

        <!-- SNS -->
        <div class="col-md-3 mb-4">
          <h5>Ikuti Kami</h5>
          <ul class="list-unstyled d-flex gap-3">
            <li><a href="https://facebook.com/" target="_blank" rel="noopener" aria-label="Facebook" class="text-light"><i class="bi bi-facebook fs-4"></i></a></li>
            <li><a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram" class="text-light"><i class="bi bi-instagram fs-4"></i></a></li>
            <li><a href="https://twitter.com/" target="_blank" rel="noopener" aria-label="Twitter" class="text-light"><i class="bi bi-twitter fs-4"></i></a></li>
            <li><a href="https://youtube.com/" target="_blank" rel="noopener" aria-label="YouTube" class="text-light"><i class="bi bi-youtube fs-4"></i></a></li>
          </ul>
        </div>

        <!-- Link Eksternal -->
        <div class="col-md-3 mb-4">
          <h5>Tautan Eksternal</h5>
          <ul class="list-unstyled">
            <li><a href="https://smkn4-tsm.sch.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Website Resmi</a></li>
            <li><a href="https://www.kemdikbud.go.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Kemdikbud</a></li>
            <li><a href="https://disdik.jabarprov.go.id" target="_blank" rel="noopener" class="text-light text-decoration-none">Disdik Jawa Barat</a></li>
          </ul>
        </div>
      </div>

      <hr class="border-light" />

      <div class="text-center">
        <small>&copy; 2025 SMKN 4 Tasikmalaya. All rights reserved.</small>
      </div>
    </div>
  </footer>

  <body style="margin:0;
             background-image:url('white.jpg');
             background-size:cover;
             background-position:center;
             background-repeat:no-repeat;
             background-attachment:fixed;">
  <h1 style="color:white; text-align:center; padding-top:40vh;"></h1>
</body>

</html>