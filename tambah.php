<?php
include "koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = $_POST['nama_motor'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "INSERT INTO motor (nama_motor, stok, harga) VALUES ('$nama','$stok','$harga')");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Motor</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-green-400 via-teal-400 to-blue-500 min-h-screen flex items-center justify-center">
  <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
    <h1 class="text-2xl font-bold text-center text-green-600 mb-6">➕ Tambah Motor</h1>
    <form method="POST" class="space-y-4">
      <div>
        <label class="block mb-1 font-semibold">Nama Motor</label>
        <input type="text" name="nama_motor" class="w-full border px-3 py-2 rounded-lg shadow" required>
      </div>
      <div>
        <label class="block mb-1 font-semibold">Stok</label>
        <input type="number" name="stok" class="w-full border px-3 py-2 rounded-lg shadow" required>
      </div>
      <div>
        <label class="block mb-1 font-semibold">Harga</label>
        <input type="number" name="harga" class="w-full border px-3 py-2 rounded-lg shadow" required>
      </div>
      <div class="flex justify-between">
        <button type="submit" name="simpan" class="bg-green-500 hover:bg-green-600 text-white px-5 py-2 rounded-xl shadow">Simpan</button>
        <a href="index.php" class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-xl shadow">Kembali</a>
      </div>
    </form>
  </div>
</body>
</html>
