<?php
include 'koneksi.php';
$query = mysqli_query($koneksi, "SELECT * FROM mahasiswa ORDER BY nama ASC");
$mahasiswa_list = mysqli_fetch_all($query, MYSQLI_ASSOC);
$no = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Mahasiswa</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans text-slate-800 flex flex-col min-h-screen">

<header class="flex items-center justify-between bg-white/80 backdrop-blur-md sticky top-0 z-30 px-6 py-4 md:ml-64 border-b border-slate-200">
  <div class="flex items-center">
    <button class="md:hidden mr-4 text-2xl text-slate-600 focus:outline-none" onclick="toggleSidebar()">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
    </button>
    <h1 class="text-2xl font-bold text-slate-800">Data Mahasiswa</h1>
  </div>
  <a href="tambah.php"
     class="inline-flex items-center gap-2 bg-indigo-600 text-white px-5 py-2.5 rounded-xl hover:bg-indigo-700 transition shadow-lg shadow-indigo-500/30 font-medium text-sm">
    + Tambah Mahasiswa
  </a>
</header>

<?php include 'sidebar.php'; ?>

<main class="md:ml-64 flex-grow flex flex-col">
  <div class="p-6 flex-grow">

  <?php if (isset($_SESSION['success'])): ?>
    <div class="bg-emerald-100 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-4 flex items-center gap-2 shadow-sm animate-fade-in-down">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
      </svg>
      <span class="font-medium"><?= $_SESSION['success']; ?></span>
    </div>
  <?php unset($_SESSION['success']); endif; ?>

  <div class="bg-white rounded-2xl shadow-lg border border-slate-200/80 p-8">

    <?php if (count($mahasiswa_list) > 0): ?>
      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="min-w-full">
          <thead class="border-b border-slate-200">
            <tr>
              <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider w-16">No</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Nama</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">NIM</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Prodi</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($mahasiswa_list as $row): ?>
            <tr class="border-b border-slate-100 hover:bg-slate-50/70 transition">
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 text-center"><?= $no++; ?></td>
              <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-semibold text-slate-800"><?= htmlspecialchars($row['nama']); ?></div>
              </td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600"><?= htmlspecialchars($row['nim']); ?></td>
              <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-600"><?= htmlspecialchars($row['prodi']); ?></td>
              <td class="px-6 py-4 whitespace-nowrap text-center">
                <div class="flex justify-center items-center gap-4">
                  
                  <!-- Button Edit -->
                  <a href="edit.php?id=<?= $row['id']; ?>" title="Edit Data"
                     class="text-slate-500 hover:text-indigo-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" />
                    </svg>
                  </a>

                  <!-- Button Hapus -->
                  <a href="hapus.php?id=<?= $row['id']; ?>" title="Hapus Data"
                     onclick="return confirm('Yakin ingin menghapus data ini?')"
                     class="text-slate-500 hover:text-rose-600 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 012 0v6a1 1 0 11-2 0V8z" clip-rule="evenodd" />
                    </svg>
                  </a>

                </div>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php else: ?>
      <!-- Empty State -->
      <div class="text-center py-16 px-6 border-2 border-dashed border-slate-200 rounded-xl">
          <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
              <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m-7.5-2.963A3.004 3.004 0 0012 15a3 3 0 100-6 3 3 0 00-3.75 2.25M12 12.75h7.5m-7.5 3H12M12 12.75a3 3 0 01-3-3m0 3a3 3 0 00-3 3m3-3h-7.5m1.5-9H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
          </svg>
          <h3 class="mt-4 text-lg font-semibold text-slate-800">Belum Ada Data Mahasiswa</h3>
          <p class="mt-1 text-sm text-slate-500">Data mahasiswa masih kosong. Silakan tambahkan data baru untuk memulai.</p>
      </div>
    <?php endif; ?>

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
