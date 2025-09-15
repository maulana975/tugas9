<?php
include "koneksi.php";
$result = mysqli_query($koneksi, "SELECT * FROM motor ORDER BY id_motor DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Motor</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 min-h-screen p-6">

  <div class="max-w-6xl mx-auto bg-white/90 backdrop-blur-md p-8 rounded-2xl shadow-2xl">
    <h1 class="text-3xl font-extrabold text-center text-indigo-600 mb-6">📊 Data Motor</h1>

    <div class="flex justify-between mb-4">
      <a href="tambah.php" class="bg-gradient-to-r from-green-400 to-green-600 text-white px-5 py-2 rounded-xl shadow hover:scale-105 transition">+ Tambah Motor</a>
      <input type="text" id="searchInput" placeholder="🔍 Cari motor..." class="border rounded-xl px-4 py-2 w-64 shadow">
    </div>

    <table class="w-full text-sm text-left border border-gray-300 rounded-lg overflow-hidden shadow-md">
      <thead class="bg-gradient-to-r from-indigo-400 to-purple-500 text-white text-center">
        <tr>
          <th class="px-4 py-3">ID</th>
          <th class="px-4 py-3">Nama Motor</th>
          <th class="px-4 py-3">Stok</th>
          <th class="px-4 py-3">Harga</th>
          <th class="px-4 py-3">Aksi</th>
        </tr>
      </thead>
      <tbody id="tableBody">
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr class="border-b hover:bg-gray-100 transition">
          <td class="px-4 py-3 text-center font-bold text-indigo-600"><?php echo $row['id_motor']; ?></td>
          <td class="px-4 py-3"><?php echo $row['nama_motor']; ?></td>
          <td class="px-4 py-3 text-center"><?php echo $row['stok']; ?></td>
          <td class="px-4 py-3 text-right font-semibold text-green-600">Rp <?php echo number_format($row['harga']); ?></td>
          <td class="px-4 py-3 text-center space-x-2">
            <a href="ubah.php?id=<?php echo $row['id_motor']; ?>" class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-lg shadow">✏️ Ubah</a>
            <a href="hapus.php?id=<?php echo $row['id_motor']; ?>" onclick="return confirm('Yakin hapus data ini?')" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-lg shadow">🗑️ Hapus</a>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>

  <script>
    // fitur pencarian
    const searchInput = document.getElementById("searchInput");
    const rows = document.querySelectorAll("#tableBody tr");
    searchInput.addEventListener("keyup", function () {
      const searchText = this.value.toLowerCase();
      rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(searchText) ? "" : "none";
      });
    });
  </script>
</body>
</html>

