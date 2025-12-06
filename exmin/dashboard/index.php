<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role'])) {
    header("Location: ../login.php");
    exit;
}
include "../config.php";

// jumlah destinasi
$j_dest = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM destinasi"))['jml'];

// jumlah layanan
$j_layanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM layanan"))['jml'];

// jumlah pemesanan
$j_pesan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM pemesanan"))['jml'];

// jumlah kontak
$j_kontak = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM kontak"))['jml'];

$admin = "/dashboard";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kelola Destinasi — ExMin Tourism</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/style.css">

    <style>
        /* CARD STATISTIK */
        .stat-box {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 25px;
        }
        .stat-card {
            padding: 20px;
            border-radius: 12px;
            background: #ffffff15;
            backdrop-filter: blur(6px);
            border: 2px solid #ffffff20;
            text-align: center;
            transition: 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            background: #ffffff25;
        }
        .stat-card i {
            font-size: 40px;
            margin-bottom: 10px;
            color: #ffd54f; /* kuning pariwisata */
        }
        .stat-card h3 {
            font-size: 26px;
            margin: 0;
            font-weight: bold;
        }
        .stat-card p {
            margin: 0;
            margin-top: 4px;
            font-size: 14px;
            opacity: 0.8;
        }

        /* CARD UTAMA */
        .card {
            border-left: 6px solid #facc15;
        }

        body.dark .stat-card {
            background: #222;
            border-color: #333;
        }

        body.dark .stat-card:hover {
            background: #333;
        }
    </style>
</head>

<body>

<!-- =======================================================
     🧭 SIDEBAR PARIWISATA
     ======================================================= -->
<div class="sidebar">
    <a href="index.php" class="active">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="destinasi/index.php">
        <i class="bi bi-geo-alt-fill"></i> Kelola Destinasi
    </a>
    <a href="layanan/index.php">
        <i class="bi bi-tools"></i> Kelola Layanan
    </a>
    <a href="pemesanan/index.php">
        <i class="bi bi-cart-check"></i> Kelola Pemesanan
    </a>
    <a href="kontak/index.php">
        <i class="bi bi-envelope-fill"></i> Kelola Kontak
    </a>
</div>

<!-- =======================================================
     📄 MAIN
     ======================================================= -->
<div class="main">

<header>
    <div class="logo">ExMin Tourism Dashboard</div>

    <div class="right">
        <button id="toggleMode">Dark Mode</button>
        <a href="../logout.php" style="margin-left: 15px;
        color:#dc2626; font-weight:600; text-decoration:none;">
            Logout
        </a>
    </div>
</header>

<div class="content">
    
    <!-- CARD UCAPAN -->
    <div class="card">
        <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['nama'] ?? '-') ?></h2>
        <p>Dashboard pariwisata dengan tema tropis dan dark mode modern.</p>
    </div>

    <!-- STATISTIK -->
    <div class="stat-box">
        <div class="stat-card">
            <i class="bi bi-geo-alt-fill"></i>
            <h3><?= $j_dest ?></h3>
            <p>Total Destinasi</p>
        </div>

        <div class="stat-card">
            <i class="bi bi-tools"></i>
            <h3><?= $j_layanan ?></h3>
            <p>Total Layanan</p>
        </div>

        <div class="stat-card">
            <i class="bi bi-cart-check"></i>
            <h3><?= $j_pesan ?></h3>
            <p>Total Pemesanan</p>
        </div>

        <div class="stat-card">
            <i class="bi bi-envelope-fill"></i>
            <h3><?= $j_kontak ?></h3>
            <p>Pesan Kontak</p>
        </div>
    </div>

</div>

<footer>
    © <?= date("Y") ?> ExMin Tourism — All Rights Reserved
</footer>

</div>

<script>
    const body = document.body;
    const btn = document.getElementById("toggleMode");

    if (localStorage.getItem("theme") === "dark") {
        body.classList.add("dark");
        btn.textContent = "Light Mode";
    }

    btn.addEventListener("click", () => {
        body.classList.toggle("dark");

        if (body.classList.contains("dark")) {
            localStorage.setItem("theme", "dark");
            btn.textContent = "Light Mode";
        } else {
            localStorage.setItem("theme", "light");
            btn.textContent = "Dark Mode";
        }
    });
</script>

</body>
</html>
