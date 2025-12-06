<?php
include "config.php";

// Pastikan form dikirim via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Ambil data dari form (sesuaikan dengan tabel kamu)
$id_destinasi      = intval($_POST['id_destinasi']);
$nama_pemesan      = mysqli_real_escape_string($conn, $_POST['nama']);
$nomor_wa          = mysqli_real_escape_string($conn, $_POST['telepon']);
$jumlah_orang      = intval($_POST['jumlah_orang']);
$tanggal_berangkat = $_POST['tanggal'];
$catatan           = mysqli_real_escape_string($conn, $_POST['catatan']);

// Validasi destinasi
$q = mysqli_query($conn, "SELECT * FROM destinasi WHERE id_destinasi = $id_destinasi");
$dest = mysqli_fetch_assoc($q);

if (!$dest) {
    die("Destinasi tidak ditemukan!");
}

// Simpan pemesanan
$query = "INSERT INTO pemesanan 
            (id_destinasi, nama_pemesan, nomor_wa, jumlah_orang, tanggal_berangkat, catatan, status_pemesanan)
          VALUES 
            ($id_destinasi, '$nama_pemesan', '$nomor_wa', $jumlah_orang, '$tanggal_berangkat', '$catatan', 'Pending')";

if (mysqli_query($conn, $query)) {
    $id_pesan = mysqli_insert_id($conn);
    header("Location: sukses.php?id=" . $id_pesan);
    exit;
} else {
    echo "Gagal menyimpan pemesanan: " . mysqli_error($conn);
}
?>
