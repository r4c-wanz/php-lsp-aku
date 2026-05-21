<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>LSP TOKO SEPATU</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
  <?php include('components/Navbar.php'); ?>
  <h1 class="text-3xl font-bold underline">
    Halaman Produk
  </h1>
  <div class="my-3">
    <a class="bg-blue-500 px-3 py-2" href="produk/tambah.php">Tambah Produk</a>
  </div>
  <div class="grid grid-cols-3">
    <?php
      include('koneksi.php');
      $query = mysqli_query($koneksi, "SELECT * FROM produk");
      $products = $query->fetch_all(MYSQLI_ASSOC);
      foreach($products as $product) {
    ?>
      <div class="mt-3 bg-slate-200 px-3 py-4">
        <img src="uploads/<?= $product['foto_produk'] ?>" alt="<?= $product['nama_produk'] ?>" class="w-full h-40 object-cover">
        <h1 class="text-3xl font-bold mb-3"><?= $product['nama_produk']?></h1>
        <div class="flex justify-between mb-1">
          <div>Rp<?= $product['harga_produk'] ?></div>
          <div>Stok: <?= $product['stok_produk'] ?></div>
        </div>
        <p class="text-lg"><?= $product['deskripsi_produk'] ?></p>
        <div class="mt-3 flex justify-between">
          <a href="produk/update.php?id=<?= $product['id_produk'] ?>" class="bg-blue-600 px-3 py-2 text-white">Update</a>
          <a href="service/produk/index.php?id=<?= $product['id_produk'] ?>" class="bg-red-600 px-3 py-2 text-white">Delete</a>
        </div>
      </div>
    <?php } ?>
  </div>
  <?php include('components/Footer.php'); ?>
</body>
</html>