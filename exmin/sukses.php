<?php
include "config.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$q = mysqli_query($conn, 
    "SELECT p.*, d.nama_destinasi 
     FROM pemesanan p 
     JOIN destinasi d ON p.id_destinasi = d.id_destinasi
     WHERE p.id_pemesanan = $id");

$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "Data tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Pemesanan Berhasil</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />

    <!-- Font Awesome -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" />

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Styles -->
    <link href="css/styles.css" rel="stylesheet">
</head>

<body>

    <!-- NAVBAR -->
   <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="index.php">ExMin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
                Menu <i class="fas fa-bars ms-1"></i>
            </button>
        </div>
    </nav>

    <section class="page-section" id="sukses">
        <div class="container mt-5 pt-4">

            <div class="row justify-content-center">
                <div class="col-lg-7">

                    <div class="card shadow p-4 text-center">
                        <div class="mb-3">
                            <i class="fas fa-check-circle text-success" style="font-size: 60px;"></i>
                        </div>

                        <h2 class="text-uppercase mb-3">Pemesanan Berhasil!</h2>

                        <p class="lead">
                            Terima kasih, <strong><?= $data['nama_pemesan']; ?></strong>.
                        </p>

                        <div class="text-start px-3">
                            <p><strong>Destinasi:</strong> <?= $data['nama_destinasi']; ?></p>
                            <p><strong>Jumlah Orang:</strong> <?= $data['jumlah_orang']; ?></p>
                            <p><strong>Tanggal Berangkat:</strong> <?= $data['tanggal_berangkat']; ?></p>
                            <p><strong>Status Pemesanan:</strong> <?= $data['status_pemesanan']; ?></p>
                            <p><strong>Tanggal Pesan:</strong> <?= $data['tanggal_pesan']; ?></p>
                        </div>

                        <hr>

                        <a href="index.php" class="btn btn-primary w-100 mt-3">
                            Kembali ke Beranda
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </section>

    <footer class="footer py-4">
        <div class="container text-center">
            <span class="text-muted">Copyright © ExMin 2025</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
</body>

</html>
