<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $hapus = mysqli_query($koneksi, "DELETE FROM mahasiswa WHERE id='$id'");

    if ($hapus) {
        $_SESSION['success'] = "Data mahasiswa berhasil dihapus";
        header("Location: mahasiswa.php");
        exit;
    } else {
        echo "Gagal menghapus: " . mysqli_error($koneksi);
    }
} else {
    header("Location: mahasiswa.php");
}
?>