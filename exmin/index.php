<?php
include "config.php";

// Ambil semua destinasi aktif
$q = mysqli_query($conn, "SELECT * FROM destinasi WHERE status_aktif = 1 ORDER BY id_destinasi DESC");
$dest_list = mysqli_fetch_all($q, MYSQLI_ASSOC);
$q = mysqli_query($conn, "SELECT * FROM layanan WHERE status_aktif = 1 ORDER BY id_layanan ASC");
$layanan = [];
while ($row = mysqli_fetch_assoc($q)) {
    $layanan[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="Explore Minang - Paket Wisata Sumatera Barat" />
    <meta name="author" content="ExMin" />
    <title>ExMin — Explore Minang</title>
    <!-- Favicon-->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <!-- Font Awesome icons (free) -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" type="text/css" />
    <!-- Core theme CSS (includes Bootstrap)-->
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        /* tambahan kecil agar masthead terlihat bagus jika belum ada styles.css khusus */
        .masthead {
            padding: 8rem 0;
            background-size: cover;
            background-position: center;
            color: #fff;
            text-align: center;
        }

        .masthead-subheading {
            font-size: 1.1rem;
            opacity: .9;
            margin-bottom: .6rem;
        }

        .masthead-heading {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: .6rem;
        }

        .portfolio-caption {
            padding: 1rem 0;
            text-align: left;
        }

        .portfolio-item {
            border-radius: 6px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
        }

        .list-group .list-group-item i {
            width: 28px;
            text-align: center;
        }

        /* responsive tweak for timeline images */
        .timeline-image img {
            width: 120px;
            height: 120px;
            object-fit: cover;
        }

        /* Membuat tinggi gambar konsisten */
        .img-destinasi {
            width: 100%;
            height: 230px;
            /* Sesuaikan tinggi gambar */
            object-fit: cover;
            /* Agar gambar rapi dan tidak gepeng */
            border-radius: 10px;
            /* Membuat tampilan lebih modern */
            display: block;
        }

        /* Card destinasi */
        .portfolio-item {
            background: #ffffff;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            transition: 0.3s;
        }

        .portfolio-item:hover {
            transform: translateY(-5px);
        }

        /* Caption rapi dan tengah */
        .portfolio-caption {
            margin-top: 15px;
        }

        .portfolio-caption-heading {
            font-size: 1.2rem;
            font-weight: 700;
        }

        .portfolio-caption-subheading {
            font-size: 0.9rem;
            color: #6c757d !important;
        }

        /* Hilangkan hover layer (+) */
        .portfolio-link,
        .portfolio-hover {
            display: none !important;
        }
    </style>
</head>

<body id="page-top">
    <!-- Navigation-->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#page-top">ExMin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive"
                aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                Menu <i class="fas fa-bars ms-1"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav text-uppercase ms-auto py-4 py-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="#destinasi">Destinasi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                </ul>

                <a href="login.php" class="btn btn-warning ms-lg-3 mt-3 mt-lg-0 text-uppercase fw-bold">
                    Login
                </a>
            </div>
        </div>
    </nav>

    <!-- Masthead-->
    <header class="masthead" style="background-image: url('https://indonesiajuara.asia/wp-content/uploads/2025/06/Mentawai-Islands-Indonesia-Juara-Trip_11zon_11zon.webp');">
        <div class="container">
            <div class="masthead-subheading">Selamat Datang di</div>
            <div class="masthead-heading text-uppercase">ExMin — Explore Minang</div>
            <p class="lead mb-4">Nikmati Keindahan Alam & Budaya Minangkabau dengan Mudah dan Terjangkau</p>
            <a class="btn btn-primary btn-xl text-uppercase" href="#destinasi">Jelajahi Destinasi</a>
        </div>
    </header>

    <!-- Tentang Kami (Timeline) -->
    <section class="page-section" id="tentang">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Tentang Kami</h2>
                <h3 class="section-subheading text-muted">Perjalanan ExMin dalam menghadirkan pengalaman wisata Minang.</h3>
            </div>

            <ul class="timeline">
                <li>
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/1.jpg" alt="..."></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4>2018</h4>
                            <h4 class="subheading">ExMin Berdiri</h4>
                        </div>
                        <div class="timeline-body">
                            <p class="text-muted">Bermula dari tim kecil yang mencintai pariwisata lokal, ExMin didirikan untuk mempermudah wisatawan menjelajahi Sumatera Barat.</p>
                        </div>
                    </div>
                </li>
                <li class="timeline-inverted">
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/2.jpg" alt="..."></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4>2020</h4>
                            <h4 class="subheading">Perluasan Rute</h4>
                        </div>
                        <div class="timeline-body">
                            <p class="text-muted">Menambah destinasi populer: Mandeh, Harau, Danau Maninjau, Bukittinggi, dan sekitarnya.</p>
                        </div>
                    </div>
                </li>
                <li>
                    <div class="timeline-image"><img class="rounded-circle img-fluid" src="assets/img/about/3.jpg" alt="..."></div>
                    <div class="timeline-panel">
                        <div class="timeline-heading">
                            <h4>2023</h4>
                            <h4 class="subheading">1000+ Wisatawan</h4>
                        </div>
                        <div class="timeline-body">
                            <p class="text-muted">Lebih dari 1000 wisatawan memakai paket kami—dengan ulasan positif dan rekomendasi yang meningkat.</p>
                        </div>
                    </div>
                </li>
                <li class="timeline-inverted">
                    <div class="timeline-image">
                        <h4>
                            Yuk<br />Jelajahi<br />Minang!
                        </h4>
                    </div>
                </li>
            </ul>
        </div>
    </section>

    <!-- Layanan -->
    <section class="page-section" id="layanan">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Layanan Kami</h2>
                <h3 class="section-subheading text-muted">Fasilitas yang selalu kami sertakan pada setiap paket.</h3>
            </div>

            <div class="row text-center">
                <?php if (empty($layanan)): ?>
                    <p class="text-muted" style="text-align:center;">Belum ada layanan tersedia.</p>
                <?php else: ?>
                    <?php foreach ($layanan as $item): ?>
                        <div class="col-md-4 mb-5">
                            <span class="fa-stack fa-4x">
                                <i class="fas fa-circle fa-stack-2x text-primary"></i>
                                <i class="fas <?= $item['icon'] ?> fa-stack-1x fa-inverse"></i>
                            </span>
                            <h4 class="my-3"><?= $item['nama_layanan'] ?></h4>
                            <p class="text-muted"><?= $item['deskripsi'] ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>


    <section class="page-section bg-light" id="destinasi">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Pilihan Destinasi Wisata</h2>
                <h3 class="section-subheading text-muted">Semua destinasi ditampilkan otomatis dari database.</h3>
            </div>

            <div class="row">
                <?php foreach ($dest_list as $d): ?>
                    <div class="col-lg-4 col-sm-6 mb-4">
                        <div class="portfolio-item">

                            <!-- Trigger Modal -->
                            <a data-bs-toggle="modal" href="#destModal<?= $d['id_destinasi']; ?>">
                                <img class="img-fluid img-destinasi"
                                    src="<?= $d['gambar_utama']; ?>"
                                    alt="<?= $d['nama_destinasi']; ?>" />

                            </a>

                            <div class="portfolio-caption">
                                <div class="portfolio-caption-heading"><?= $d['nama_destinasi']; ?></div>
                                <div class="portfolio-caption-subheading text-muted">
                                    <?= $d['deskripsi_singkat']; ?>
                                </div>

                                <a data-bs-toggle="modal"
                                    href="#destModal<?= $d['id_destinasi']; ?>"
                                    class="btn btn-sm btn-primary mt-2">
                                    Lihat Detail
                                </a>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>


    <!-- Kontak (List Sosial Media) -->
    <section class="page-section" id="kontak">
        <div class="container">
            <div class="text-center">
                <h2 class="section-heading text-uppercase">Kontak Kami</h2>
                <h3 class="section-subheading text-muted">Hubungi ExMin melalui salah satu akun berikut.</h3>
            </div>

            <?php
            include "config.php";

            // Ambil hanya yang aktif
            $kontak = mysqli_query($conn, "SELECT * FROM kontak WHERE status_aktif = 1 ORDER BY id_kontak ASC");

            // Mapping icon default jika kosong
            function iconDefault($jenis)
            {
                return [
                    "instagram" => "fab fa-instagram text-danger",
                    "email"     => "fas fa-envelope text-primary",
                    "whatsapp"  => "fab fa-whatsapp text-success",
                    "lokasi"    => "fas fa-map-marker-alt text-danger"
                ][$jenis];
            }

            // Mapping link otomatis
            function generateLink($jenis, $nilai)
            {
                switch ($jenis) {
                    case "instagram":
                        return "https://instagram.com/" . $nilai;
                    case "email":
                        return "mailto:" . $nilai;
                    case "whatsapp":
                        return "https://wa.me/" . preg_replace('/\D/', '', $nilai);
                    case "lokasi":
                        return $nilai; // bisa berupa link maps
                }
            }
            ?>

            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <ul class="list-group list-group-flush text-start">

                        <?php while ($k = mysqli_fetch_assoc($kontak)) {
                            $icon = $k['icon'] ? $k['icon'] : iconDefault($k['jenis_kontak']);
                            $link = generateLink($k['jenis_kontak'], $k['nilai']);
                            $label = ucfirst($k['jenis_kontak']);
                        ?>

                            <li class="list-group-item">
                                <i class="<?= $icon ?>"></i>
                                <strong><?= $label ?>:</strong>
                                <a href="<?= $link ?>" target="_blank"><?= $k['nilai'] ?></a>
                            </li>

                        <?php } ?>

                    </ul>
                </div>
            </div>
        </div>
    </section>


    <!-- Footer-->
    <footer class="footer py-4">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 text-lg-start">Copyright &copy; ExMin 2025</div>
                <div class="col-lg-4 my-3 my-lg-0 text-center">
                    <a class="btn btn-dark btn-social mx-2" href="#!" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a class="btn btn-dark btn-social mx-2" href="#!" aria-label="Email"><i class="fas fa-envelope"></i></a>
                    <a class="btn btn-dark btn-social mx-2" href="#!" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a class="link-dark text-decoration-none me-3" href="#!">Privacy Policy</a>
                    <a class="link-dark text-decoration-none" href="#!">Terms of Use</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ================== MODAL OTOMATIS UNTUK SEMUA DESTINASI ================== -->
    <?php foreach ($dest_list as $d): ?>
        <div class="portfolio-modal modal fade" id="destModal<?= $d['id_destinasi']; ?>" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">

                    <div class="close-modal" data-bs-dismiss="modal">
                        <img src="assets/img/close-icon.svg" alt="Close" />
                    </div>

                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">

                                <div class="modal-body text-center">

                                    <h2 class="text-uppercase"><?= $d['nama_destinasi']; ?></h2>
                                    <p class="item-intro text-muted"><?= $d['deskripsi_singkat']; ?></p>

                                    <img class="img-fluid d-block mx-auto mb-3"
                                        src="<?= $d['gambar_utama']; ?>"
                                        alt="<?= $d['nama_destinasi']; ?>">

                                    <p><?= $d['deskripsi_lengkap']; ?></p>

                                    <ul class="list-inline">
                                        <li><strong>Harga:</strong> Rp <?= number_format($d['harga'], 0, ',', '.'); ?>/orang</li>
                                    </ul>

                                    <a class="btn btn-primary btn-xl text-uppercase"
                                        href="pemesanan.php?id_destinasi=<?= $d['id_destinasi']; ?>">
                                        <i class="fas fa-ticket-alt me-1"></i> Pesan Sekarang
                                    </a>

                                    <button class="btn btn-secondary btn-xl text-uppercase mt-2"
                                        data-bs-dismiss="modal" type="button">
                                        Tutup
                                    </button>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    <?php endforeach; ?>

    <!-- Bootstrap core JS-->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Core theme JS (StartBootstrap may include additional behavior like smooth scrolling) -->
    <script src="js/scripts.js"></script>
</body>

</html>