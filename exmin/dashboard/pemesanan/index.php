<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role'])) {
    header("Location: /login.php");
    exit;
}

$admin = "/dashboard";

// ====== KONEKSI DATABASE ======
include "../../config.php";

$q = mysqli_query(
    $conn,
    "SELECT p.*, d.nama_destinasi 
     FROM pemesanan p
     LEFT JOIN destinasi d ON p.id_destinasi = d.id_destinasi
     ORDER BY p.id_pemesanan DESC"
);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Kelola Pemesanan — ExMin Tourism</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            padding: 12px 14px;
            border-bottom: 1px solid var(--sidebar-border);
            text-align: left;
            color: var(--text-color);
        }

        .table th {
            background: var(--card-bg);
            font-weight: 700;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-warning {
            background: #ffb74d;
            color: #fff;
        }

        .badge-success {
            background: #4caf50;
            color: #fff;
        }

        .badge-danger {
            background: #f44336;
            color: #fff;
        }

        .btn-warning.small,
        .btn-danger.small {
            padding: 6px 10px;
            font-size: 12px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
        }

        .btn-warning.small {
            background: #ffa726;
            color: white;
        }

        .btn-danger.small {
            background: #e53935;
            color: white;
        }

        .btn-warning.small:hover {
            background: #fb8c00;
        }

        .btn-danger.small:hover {
            background: #c62828;
        }
    </style>
</head>

<body>

    <!-- =======================================================
     🧭 SIDEBAR 
======================================================= -->
    <div class="sidebar">
        <a href="../index.php">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <a href="../destinasi/index.php" >
            <i class="bi bi-geo-alt-fill"></i> Kelola Destinasi
        </a>

        <a href="../layanan/index.php" >
            <i class="bi bi-tools"></i> Kelola Layanan
        </a>

        <a href="../pemesanan/index.php" class="active">
            <i class="bi bi-cart-check"></i> Kelola Pemesanan
        </a>

        <a href="../kontak/index.php">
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
                <a href="../../logout.php" style="margin-left: 15px; color:#dc2626; font-weight:600; text-decoration:none;">Logout</a>
            </div>
        </header>

        <!-- =======================================================
     📌 CONTENT KHUSUS KELOLA DESTINASI
======================================================= -->
        <div class="content">
            <div class="card">
                <h2>Kelola Pemesanan</h2>

                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Pemesan</th>
                            <th>Destinasi</th>
                            <th>Nomor WA</th>
                            <th>Orang</th>
                            <th>Tgl Berangkat</th>
                            <th>Status</th>
                            <th>Tgl Pesan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;
                        while ($d = mysqli_fetch_assoc($q)) {
                        ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td><?= $d['nama_pemesan'] ?></td>

                                <td><?= $d['nama_destinasi'] ?></td>

                                <td>
                                    <a href="https://wa.me/62<?= substr($d['nomor_wa'], 1) ?>"
                                        target="_blank"
                                        style="color: var(--primary); font-weight:600;">
                                        <?= $d['nomor_wa'] ?>
                                    </a>
                                </td>

                                <td><?= $d['jumlah_orang'] ?></td>

                                <td><?= $d['tanggal_berangkat'] ?></td>

                                <td>
                                    <?php if ($d['status_pemesanan'] == 'pending') { ?>
                                        <span class="badge badge-warning">Pending</span>
                                    <?php } elseif ($d['status_pemesanan'] == 'confirmed') { ?>
                                        <span class="badge badge-success">Confirmed</span>
                                    <?php } else { ?>
                                        <span class="badge badge-danger">Cancelled</span>
                                    <?php } ?>
                                </td>

                                <td><?= $d['tanggal_pesan'] ?></td>

                                <td>
                                    <a href="edit.php?id=<?= $d['id_pemesanan'] ?>" class="btn-warning small">Edit</a>
                                    <a href="hapus.php?id=<?= $d['id_pemesanan'] ?>" class="btn-danger small"
                                        onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>

                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <footer>
            © <?= date("Y") ?> ExMin Tourism — All Rights Reserved
        </footer>

    </div>

    <!-- =======================================================
     🌙 DARK MODE SCRIPT
======================================================= -->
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