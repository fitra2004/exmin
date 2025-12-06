<?php
include "config.php";

// Jika tidak ada ID, kembali ke halaman utama
if (!isset($_GET['id_destinasi'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id_destinasi']);

// Ambil data destinasi berdasarkan ID
$q = mysqli_query($conn, "SELECT * FROM destinasi WHERE id_destinasi = $id");
$dest = mysqli_fetch_assoc($q);

if (!$dest) {
    echo "Destinasi tidak ditemukan!";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Pemesanan – <?= $dest['nama_destinasi']; ?></title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css?family=Roboto+Slab:400,100,300,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet">
</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="index.php">ExMin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive">
                Menu <i class="fas fa-bars ms-1"></i>
            </button>
        </div>
    </nav>

    <section class="page-section" id="pemesanan">
        <div class="container mt-5 pt-4">

            <div class="row align-items-start">

                <!-- KIRI: Detail Destinasi -->
                <div class="col-lg-6 mb-4">
                    <div class="card shadow">
                        <img src="<?= $dest['gambar_utama']; ?>" class="card-img-top" alt="<?= $dest['nama_destinasi']; ?>">
                        <div class="card-body text-center">
                            <h2 class="text-uppercase"><?= $dest['nama_destinasi']; ?></h2>

                            <p class="text-muted">
                                <?= nl2br($dest['deskripsi_singkat']); ?>
                            </p>

                            <p><strong>Harga:</strong>
                                Rp <?= number_format($dest['harga'], 0, ',', '.'); ?>/orang
                            </p>
                        </div>
                    </div>
                </div>

                <!-- KANAN: Form Pemesanan -->
                <div class="col-lg-6">
                    <div class="card p-4 shadow">
                        <h3 class="text-center text-uppercase mb-3">Form Pemesanan</h3>

                        <form action="proses_pemesanan.php" method="POST">

                            <input type="hidden" name="id_destinasi" value="<?= $dest['id_destinasi']; ?>">

                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nomor WA</label>
                                <input type="text" name="telepon" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Tanggal Perjalanan</label>
                                <input type="date" name="tanggal" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jumlah Orang</label>
                                <input type="number" name="jumlah_orang" min="1" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Catatan (Opsional)</label>
                                <textarea name="catatan" class="form-control" rows="3"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Kirim Pemesanan
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <footer class="footer py-4">
        <div class="container text-center">
            Copyright &copy; ExMin 2025
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
</body>

</html>
