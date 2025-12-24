<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<div
  id="sidebar"
  class="fixed z-40 inset-y-0 left-0 w-64 bg-slate-900 text-slate-100
         transform -translate-x-full md:translate-x-0
         transition-transform duration-300"
>

  <!-- LOGO -->
  <div class="flex items-center gap-3 p-6 border-b border-slate-800">
    <!-- Logo (bisa ganti src sesuai file kamu) -->
    <img src="https://unuha.ac.id/wp-content/uploads/2022/08/LOGO-UNIV-UNUHA-768x768.png" alt="Logo" class="w-10 h-10 rounded-full">
    <div>
      <h3 class="text-lg font-bold tracking-wide">BIOMAS</h3>
      <span class="text-xs text-slate-400 uppercase tracking-wider">Sistem Akademik</span>
    </div>
  </div>

  <nav class="p-4 space-y-3">

    <!-- DASHBOARD -->
    <a href="dashboard.php"
       class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium
       <?= $currentPage == 'dashboard.php'
            ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30'
            : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">
      
      <!-- Icon Dashboard -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
           viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4" />
      </svg>

      <span>Dashboard</span>
    </a>

    <!-- MAHASISWA -->
    <a href="mahasiswa.php"
       class="flex items-center gap-3 px-4 py-3 rounded-xl transition font-medium
       <?= in_array($currentPage, ['mahasiswa.php','edit.php','hapus.php','ubah.php','tambah.php'])
            ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/30'
            : 'text-slate-400 hover:bg-slate-800 hover:text-white'; ?>">

      <!-- Icon User -->
      <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
           viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
          d="M12 12a4 4 0 100-8 4 4 0 000 8zm0 2c-3.866 0-7 1.79-7 4v2h14v-2c0-2.21-3.134-4-7-4z" />
      </svg>

      <span>Mahasiswa</span>
    </a>

  </nav>
</div>

<!-- OVERLAY -->
<div
  id="overlay"
  class="fixed inset-0 bg-black bg-opacity-50 hidden md:hidden z-30"
  onclick="toggleSidebar()"
></div>
