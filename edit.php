<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa WHERE id='$id'");
$row = mysqli_fetch_assoc($query);

$error = "";
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $prodi = $_POST['prodi'];

    $cek_nim = mysqli_query($koneksi, "SELECT nim FROM mahasiswa WHERE nim = '$nim' AND id != '$id'");
    if (mysqli_num_rows($cek_nim) > 0) {
        $error = "NIM sudah terdaftar pada mahasiswa lain!";
    } else {
        $update = mysqli_query($koneksi, "UPDATE mahasiswa SET nama='$nama', nim='$nim', prodi='$prodi' WHERE id='$id'");

        if ($update) {
            $_SESSION['success'] = "Data mahasiswa berhasil diperbarui";
            header("Location: mahasiswa.php");
            exit;
        } else {
            $error = "Gagal update: " . mysqli_error($koneksi);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Mahasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 flex flex-col min-h-screen">
  <div class="flex-grow flex items-center justify-center p-6">
  <div class="w-full max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-slate-100">
    <h2 class="text-2xl font-bold mb-6 text-slate-800">Edit Data Mahasiswa</h2>

    <?php if ($error): ?>
    <div class="bg-rose-50 border border-rose-200 text-rose-600 px-4 py-3 rounded-xl mb-6 flex items-center gap-2">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" /></svg>
      <span><?= $error ?></span>
    </div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-5">
        <label class="block text-sm font-medium text-slate-600 mb-2">Nama Lengkap</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($row['nama']) ?>" class="w-full border border-slate-300 p-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" required>
      </div>
      <div class="mb-5">
        <label class="block text-sm font-medium text-slate-600 mb-2">NIM</label>
        <input type="text" name="nim" value="<?= htmlspecialchars($row['nim']) ?>" class="w-full border border-slate-300 p-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" required>
      </div>
      <div class="mb-8">
        <label class="block text-sm font-medium text-slate-600 mb-2">Program Studi</label>
        <input type="text" name="prodi" value="<?= htmlspecialchars($row['prodi']) ?>" class="w-full border border-slate-300 p-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition" required>
      </div>
      <div class="flex items-center justify-end gap-4">
        <a href="mahasiswa.php" class="text-slate-500 hover:text-slate-700 font-medium px-4 py-2">Batal</a>
        <button type="submit" name="submit" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 font-medium">Simpan Perubahan</button>
      </div>
    </form>
  </div>
  </div>
  <footer class="py-4 text-center text-slate-500 text-sm border-t border-slate-200 bg-white w-full">
    <p>di buat oleh <span class="font-medium text-slate-600">Maulana Aziz (2355202048)</span></p>
  </footer>
</body>
</html>