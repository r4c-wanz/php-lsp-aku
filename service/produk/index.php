<?php
  if(isset($_POST['tambah'])){
    tambahData();
  }
  
  function tambahData(){
    include '../../koneksi.php';
    $nama = $_POST['nama_produk'] ? $koneksi->real_escape_string($_POST['nama_produk']) : '';
    $harga = $_POST['harga_produk'] ? $koneksi->real_escape_string($_POST['harga_produk']) : 0;
    $stok = $_POST['stok_produk'] ? $koneksi->real_escape_string($_POST['stok_produk']) : 0;
    $foto = $_FILES["foto_produk"]["name"];
    $deskripsi = $_POST['deskripsi_produk'] ? $koneksi->real_escape_string($_POST['deskripsi_produk']) : "";

    $targetUpload = '../../uploads/';
    $targetFile = $targetUpload . basename($foto);

    // Cek tipe file
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    if($imageFileType != ('jpg' || 'png' || 'jpeg')){
      echo "<script>
        alert('File harus berupa jpg, jpeg, atau png');
        window.location.href = '../../produk/tambah.php';
      </script>";
    }else{
      // Cek Ukuran file
      // $fileSize = $_FILES["foto_produk"]["size"];
      if($fileSize > 5000000){
        echo "<script>
          alert('File harus kurang dari 5 MB');
          window.location.href = '../../produk/tambah.php';
        </script>";
      }else{
        if(move_uploaded_file($_FILES["foto_produk"]["tmp_name"], $targetFile)){
          $sql = mysqli_query($koneksi, "INSERT INTO produk (nama_produk, harga_produk, stok_produk, foto_produk, deskripsi_produk) VALUES ('$nama', '$harga', '$stok', '$foto', '$deskripsi')");
          echo "<script>
            alert('Produk berhasil ditambah');
            window.location.href = '../../produk.php';
          </script>";
        }
      }
    }
  }

?>