<?php
    session_start();
  require_once __DIR__ . '/../database/db.php';

  if(!isset($_SESSION['access']) && $_SESSION['access'] !== true){
    echo "<script>
            alert('Sesi anda habis. Harap Login Terlebih Dahulu');
            window.location.href = 'login.php';
        </script>";
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pegawai</title>
    <!-- CSS -->
     <link rel="stylesheet" href="../Assets/Styles/field.css">
</head>
<body>
    <div class="container">
        <!-- header -->
         <header>
            <h1>Tambah Data Pegawai</h1>
            <p>Tambahkan data pegawai, pastikan data lengkap!!</p>
         </header>
        <!-- end header -->

        <!-- Form -->
         <form method="post" >
            <label for="nama">Nama Pegawai</label>
            <input type="text" name="nama" id="nama" placeholder="Nama Pegawai" autocomplete="off">
            
            <label for="tgl">Tanggal Lahir</label>
            <input type="text" name="tgl" id="tgl" placeholder="Tanggal Lahir" autocomplete="off">

            <label for="id_jabatan">ID Jabatan</label>
            <input type="text" name="id_jabatan" id="id_jabatan" placeholder="ID Jabatan" autocomplete="off">

            <label for="foto">Foto</label>
            <input type="text" name="foto" id="foto">

            <label for="keterangan">Keterangan</label>
            <input type="text" name="keterangan" id="keterangan">

            <label for="gender">Jenis Kelamin</label>
            <input type="text" name="gender" id="gender">

            <button type="submit" name="submit">Tambah Data</button>
         </form>
        <!-- End Form -->
    </div>
</body>
</html>