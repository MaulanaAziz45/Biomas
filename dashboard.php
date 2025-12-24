<?php
include 'koneksi.php';

// Hitung total mahasiswa
$query_mhs = mysqli_query($koneksi, "SELECT COUNT(*) as total FROM mahasiswa");
$row_mhs = mysqli_fetch_assoc($query_mhs);
$total_mhs = $row_mhs['total'];

// Hitung total prodi
$query_prodi = mysqli_query($koneksi, "SELECT COUNT(DISTINCT prodi) as total FROM mahasiswa");
$row_prodi = mysqli_fetch_assoc($query_prodi);
$total_prodi = $row_prodi['total'];

// Ambil 5 mahasiswa terbaru
$query_latest = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY id DESC LIMIT 5");
$latest_mhs = mysqli_fetch_all($query_latest, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans text-slate-800 flex flex-col min-h-screen">

<header class="flex items-center justify-between bg-white/80 backdrop-blur-md sticky top-0 z-30 px-6 py-4 md:ml-64 border-b border-slate-200">
  <div class="flex items-center">
    <button class="md:hidden mr-4 text-2xl text-slate-600 focus:outline-none" onclick="toggleSidebar()">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
    </button>
    <h1 class="text-2xl font-bold text-slate-800">Dashboard</h1>
  </div>
  <div class="flex items-center gap-3">
      <div class="text-right hidden md:block">
          <div class="text-sm font-bold text-slate-700">Administrator</div>
          <div class="text-xs text-slate-500">Admin Panel</div>
      </div>
      <div class="h-10 w-10 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">A</div>
  </div>
</header>

<?php include 'sidebar.php'; ?>

<main class="p-6 md:ml-64 flex-grow flex flex-col gap-6">

  <!-- Welcome Banner -->
  <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200 flex flex-col md:flex-row items-center justify-between gap-4">
      <div>
          <h2 class="text-xl font-bold text-slate-800">Selamat Datang, Admin! 👋</h2>
          <p class="text-slate-500 mt-1">Ini adalah halaman ringkasan data akademik universitas.</p>
      </div>
      <a href="tambah.php" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 font-medium text-sm whitespace-nowrap">
          + Tambah Mahasiswa
      </a>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Card Total Mahasiswa -->
    <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 text-white p-6 rounded-2xl shadow-lg shadow-indigo-500/30 flex items-center justify-between hover:shadow-xl transition group">
      <div>
        <h2 class="text-indigo-100 font-medium mb-1">Total Mahasiswa</h2>
        <p class="text-4xl font-bold"><?= $total_mhs; ?></p>
        <a href="mahasiswa.php" class="text-xs text-indigo-200 mt-3 inline-block hover:text-white transition">Lihat Detail &rarr;</a>
      </div>
      <div class="bg-white/20 p-4 rounded-2xl text-white group-hover:scale-110 transition duration-300">
        <!-- Icon User -->
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 4a3 3 0 100-6 3 3 0 000 6z"/>
        </svg>
      </div>
    </div>

    <!-- Card Total Prodi -->
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 text-white p-6 rounded-2xl shadow-lg shadow-emerald-500/30 flex items-center justify-between hover:shadow-xl transition group">
      <div>
        <h2 class="text-emerald-100 font-medium mb-1">Total Program Studi</h2>
        <p class="text-4xl font-bold"><?= $total_prodi; ?></p>
        <span class="text-xs text-emerald-200 mt-3 inline-block">Terdata di sistem</span>
      </div>
      <div class="bg-white/20 p-4 rounded-2xl text-white group-hover:scale-110 transition duration-300">
        <!-- Icon Academic -->
        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none"
             viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 14l9-5-9-5-9 5 9 5z"/>
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M12 14l6.16-3.422A12.083 12.083 0 0112 21.5c-2.8 0-5.4-.96-7.54-2.578L12 14z"/>
        </svg>
      </div>
    </div>

  </div>



</main>

<script>
function toggleSidebar() {
  document.getElementById('sidebar').classList.toggle('-translate-x-full');
  document.getElementById('overlay').classList.toggle('hidden');
}
</script>

</body>
</html>
