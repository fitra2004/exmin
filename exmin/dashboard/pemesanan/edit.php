<?php
session_start();
include "../../config.php";

if (!isset($_SESSION['role'])) {
    header("Location: /login.php");
    exit;
}

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM pemesanan WHERE id_pemesanan = '$id'");
$data = mysqli_fetch_assoc($q);

$dest = mysqli_query($conn, "SELECT * FROM destinasi ORDER BY nama_destinasi ASC");

if (isset($_POST['submit'])) {
    $id_destinasi  = $_POST['id_destinasi'];
    $nama          = $_POST['nama_pemesan'];
    $wa            = $_POST['nomor_wa'];
    $jumlah        = $_POST['jumlah_orang'];
    $tanggal       = $_POST['tanggal_berangkat'];
    $catatan       = $_POST['catatan'];
    $status        = $_POST['status_pemesanan'];

    mysqli_query($conn,
        "UPDATE pemesanan SET 
            id_destinasi='$id_destinasi',
            nama_pemesan='$nama',
            nomor_wa='$wa',
            jumlah_orang='$jumlah',
            tanggal_berangkat='$tanggal',
            catatan='$catatan',
            status_pemesanan='$status'
         WHERE id_pemesanan='$id'"
    );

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

        <a href="index.php" >
            <i class="bi bi-geo-alt-fill"></i> Kelola Destinasi
        </a>

        <a href="../layanan/index.php">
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
     📌 CONTENT KHUSUS EDIT DESTINASI
======================================================= -->
        <div class="content">
    <div class="card">

        <h2>Edit Pemesanan</h2>

        <form method="POST">

            <label class="form-label">Destinasi</label>
            <select name="id_destinasi" class="form-input" required>
                <?php while ($d = mysqli_fetch_assoc($dest)): ?>
                <option value="<?= $d['id_destinasi'] ?>" 
                    <?= $d['id_destinasi'] == $data['id_destinasi'] ? "selected" : "" ?>>
                    <?= $d['nama_destinasi'] ?>
                </option>
                <?php endwhile; ?>
            </select>

            <label class="form-label">Nama Pemesan</label>
            <input type="text" name="nama_pemesan" class="form-input" 
                   value="<?= $data['nama_pemesan'] ?>" required>

            <label class="form-label">Nomor WA</label>
            <input type="text" name="nomor_wa" class="form-input" 
                   value="<?= $data['nomor_wa'] ?>" required>

            <label class="form-label">Jumlah Orang</label>
            <input type="number" name="jumlah_orang" class="form-input" 
                   value="<?= $data['jumlah_orang'] ?>" required>

            <label class="form-label">Tanggal Berangkat</label>
            <input type="date" name="tanggal_berangkat" class="form-input" 
                   value="<?= $data['tanggal_berangkat'] ?>" required>

            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-textarea"><?= $data['catatan'] ?></textarea>

            <label class="form-label">Status Pemesanan</label>
            <select name="status_pemesanan" class="form-input">
                <option value="pending"   <?= $data['status_pemesanan']=='pending'?'selected':'' ?>>Pending</option>
                <option value="confirmed" <?= $data['status_pemesanan']=='confirmed'?'selected':'' ?>>Confirmed</option>
                <option value="cancelled" <?= $data['status_pemesanan']=='cancelled'?'selected':'' ?>>Cancelled</option>
            </select>

            <button type="submit" name="submit" class="btn-warning" style="margin-top:20px;">
                Update
            </button>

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