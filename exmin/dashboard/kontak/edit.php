<?php
session_start();
include "../../config.php";

// Ambil ID kontak dari URL
$id = $_GET['id'];

// Ambil data kontak berdasarkan ID
$data = mysqli_query($conn, "SELECT * FROM kontak WHERE id_kontak='$id'");
$d = mysqli_fetch_assoc($data);

// Jika tombol submit ditekan
if (isset($_POST['submit'])) {

    $jenis      = $_POST['jenis_kontak'];
    $nilai      = $_POST['nilai'];
    $icon       = $_POST['icon'];
    $status     = $_POST['status_aktif'];

    // Update data kontak
    mysqli_query($conn, "
        UPDATE kontak SET
            jenis_kontak='$jenis',
            nilai='$nilai',
            icon='$icon',
            status_aktif='$status'
        WHERE id_kontak='$id'
    ");

    // Redirect kembali ke halaman index
    header("Location: index.php");
    exit;
}
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Kelola Destinasi — ExMin Tourism</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        /* ========================
   FORM EDIT DESTINASI
======================== */

        .form-label {
            display: block;
            font-weight: 600;
            margin-top: 12px;
            margin-bottom: 5px;
            color: var(--text-color);
        }

        .form-input,
        .form-textarea,
        select {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--sidebar-border);
            background: var(--card-bg);
            color: var(--text-color);
            border-radius: 8px;
            margin-bottom: 12px;
            outline: none;
            transition: 0.25s ease;
        }

        .form-input:focus,
        .form-textarea:focus,
        select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 4px var(--primary);
        }

        .form-textarea {
            height: 130px;
            resize: vertical;
        }

        /* Button Update (warna kuning) */
        .btn-warning {
            padding: 12px 18px;
            background: #f59e0b;
            /* kuning pariwisata */
            border: none;
            color: white;
            font-weight: 600;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.25s;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        /* Preview gambar */
        .preview-img {
            margin-top: 12px;
            border-radius: 8px;
            border: 1px solid var(--sidebar-border);
            padding: 4px;
            background: var(--card-bg);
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

        <a href="index.php">
            <i class="bi bi-geo-alt-fill"></i> Kelola Destinasi
        </a>

        <a href="../layanan/index.php" >
            <i class="bi bi-tools"></i> Kelola Layanan
        </a>

        <a href="../pemesanan/index.php">
            <i class="bi bi-cart-check"></i> Kelola Pemesanan
        </a>

        <a href="../kontak/index.php" class="active">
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
     📌 CONTENT KHUSUS EDIT DESTINASI
======================================================= -->
        <div class="content">
            <div class="card">
                <h2>Edit Kontak</h2>

                <form method="POST">

                    <label class="form-label">Jenis Kontak</label>
                    <select name="jenis_kontak" class="form-input" required>
                        <option value="instagram" <?= ($d['jenis_kontak'] == 'instagram') ? "selected" : "" ?>>Instagram</option>
                        <option value="email" <?= ($d['jenis_kontak'] == 'email') ? "selected" : "" ?>>Email</option>
                        <option value="whatsapp" <?= ($d['jenis_kontak'] == 'whatsapp') ? "selected" : "" ?>>WhatsApp</option>
                        <option value="lokasi" <?= ($d['jenis_kontak'] == 'lokasi') ? "selected" : "" ?>>Lokasi</option>
                    </select>

                    <label class="form-label">Nilai Kontak</label>
                    <input type="text" name="nilai" value="<?= $d['nilai'] ?>" class="form-input" required placeholder="Contoh: @username / email / nomor WA / alamat">

                    <label class="form-label">Icon</label>
                    <input type="text" name="icon" value="<?= $d['icon'] ?>" class="form-input" placeholder="fa-instagram, fa-envelope, fa-whatsapp, fa-map">
                    <div class="preview-icon">
                        <i class="fas <?= $d['icon'] ?>"></i>
                    </div>

                    <label class="form-label">Status</label>
                    <select name="status_aktif" class="form-input">
                        <option value="1" <?= ($d['status_aktif'] == 1) ? "selected" : "" ?>>Aktif</option>
                        <option value="0" <?= ($d['status_aktif'] == 0) ? "selected" : "" ?>>Nonaktif</option>
                    </select>

                    <button type="submit" name="submit" class="btn-warning">Update</button>

                </form>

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