<?php
include "koneksi.php";
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM motor WHERE id_motor='$id'");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_motor'];
    $stok = $_POST['stok'];
    $harga = $_POST['harga'];

    mysqli_query($koneksi, "UPDATE motor SET nama_motor='$nama', stok='$stok', harga='$harga' WHERE id_motor='$id'");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ubah Motor</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-yellow-400 via-orange-400 to-red-500 min-h-screen flex items-center justify-center">
  <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md">
    <h1 class="text-2xl font-bold text-center text-yellow-600 mb-6">✏️ Ubah Motor</h1>
    <form method="POST" class="space-y-4">
      <div>
        <label class="block mb-1 font-semibold">Nama Motor</label>
        <input type="text" name="nama_motor" value="<?php echo $row['nama_motor']; ?>" class="w-full border px-3 py-2 rounded-lg shadow" required>
      </div>
      <div>
        <label class="block mb-1 font-semibold">Stok</label>
        <input type="number" name="stok" value="<?php echo $row['stok']; ?>" class="w-full border px-3 py-2 rounded-lg shadow" required>
      </div>
      <div>
        <label class="block mb-1 font-semibold">Harga</label>
        <input type="number" name="harga" value="<?php echo $row['harga']; ?>" class="w-full border px-3 py-2 rounded-lg shadow" required>
      </div>
      <div class="flex justify-between">
        <button type="submit" name="update" class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-xl shadow">Update</button>
        <a href="index.php" class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-xl shadow">Kembali</a>
      </div>
    </form>
  </div>
</body>
</html>
