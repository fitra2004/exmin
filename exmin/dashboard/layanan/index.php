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

// QUERY UNTUK MENAMPILKAN DATA LAYANAN
$q = mysqli_query(
    $conn,
    "SELECT * FROM layanan ORDER BY id_layanan DESC"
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
        /* ================================
   TABEL LAYANAN (DASHBOARD ADMIN)
================================ */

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

        <a href="../destinasi/index.php">
            <i class="bi bi-geo-alt-fill"></i> Kelola Destinasi
        </a>

        <a href="../layanan/index.php" class="active">
            <i class="bi bi-tools"></i> Kelola Layanan
        </a>

        <a href="../pemesanan/index.php">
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
     📌 CONTENT KHUSUS KELOLA LAYANAN
======================================================= -->
        <div class="content">
            <div class="card">

                <h2 style="margin-bottom: 10px;">Kelola Layanan</h2>
                <p>Daftar layanan wisata yang tersedia dalam sistem.</p>

                <a href="tambah.php"
                    style="
               padding: 8px 15px; 
               background: var(--primary); 
               color:white; 
               border-radius:6px; 
               text-decoration:none;
               font-weight:600;
               display:inline-block;
               margin: 15px 0;">
                    + Tambah Layanan
                </a>

                <h2>Kelola Layanan</h2>

                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Layanan</th>
                            <th>Icon</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $q = mysqli_query($conn, "SELECT * FROM layanan ORDER BY id_layanan DESC");
                        while ($row = mysqli_fetch_assoc($q)):
                        ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= $row['nama_layanan'] ?></td>

                                <td>
                                    <i class="fas <?= $row['icon'] ?>"></i>
                                    <small>(<?= $row['icon'] ?>)</small>
                                </td>

                                <td><?= substr($row['deskripsi'], 0, 60) ?>...</td>

                                <td>
                                    <?php if ($row['status_aktif'] == 1): ?>
                                        <span class="badge badge-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge badge-danger">Non Aktif</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <a href="edit.php?id=<?= $row['id_layanan'] ?>" class="btn-warning small">Edit</a>
                                    <a href="hapus.php?id=<?= $row['id_layanan'] ?>"
                                        class="btn-danger small"
                                        onclick="return confirm('Yakin ingin menghapus layanan ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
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