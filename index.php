<?php
  session_start();
  require_once __DIR__ . '/database/db.php';

  if(!isset($_SESSION['access']) && $_SESSION['access'] !== true){
    echo "<script>
            alert('Sesi anda habis. Harap Login Terlebih Dahulu');
            window.location.href = 'apps/login.php';
        </script>";
  }

  // Ambil koneksi PDO
  $db = Database::getInstance()->getConnection();

  $stmt = $db->prepare("SELECT * FROM pegawai");
  $stmt->execute();

  $result = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Employer Data</title>

    <!-- CSS -->
    <link rel="stylesheet" href="Assets/Styles/style.css" />
  </head>
  <body>
    <div class="container">
      <!-- Header -->
      <header>
        <h1>Employer List</h1>
        <p>Daftar data pegawai perusahaan</p>
      </header>
      <!-- End Header -->

      <!-- Navigation -->
      <nav class="navbar">
        <div class="search-box">
          <input
            placeholder="Search"
            type="text"
            name="search"
            id="search"
            autocomplete="off"
          />
        </div>
        <div class="button">
          <a class="add" href="apps/insert.php">Add Employ</a>
          <a class="logout" href="apps/logout.php">Logout</a>
        </div>
      </nav>
      <!-- End Navigation -->

      <!-- Main  -->
      <main id="main">
        <table border="1" cellpadding="10" cellspacing="0">
          <thead>
            <tr>
              <th class="id">Id</th>
              <th class="nama">nama</th>
              <th class="tgl">Tanggal Lahir</th>
              <th class="id_jabatan">Id Jabatan</th>
              <th class="foto">Foto</th>
              <th class="keterangan">keterangan</th>
              <th class="Gender">Gender</th>
              <th class="aksi">Aksi</th>
            </tr>
          </thead>

          <!-- Cek Kalau Data Kosong -->
          <?php if(empty($result)): ?>
            <tr>
              <td colspan="8" class="message-container">
                <h3 class="message">Data Tidak Tersedia</h3>
              </td>
            </tr>
            <?php endif;?>
            <!-- Cetak Data Dari Database -->
          <?php 
            $id = 0;
            foreach($result as $row): 
            ?>
          <tbody>
            <tr>
              <td class="id"><?= $id+=1; ?></td>
              <td class="nama"><?= $row['nama_pegawai']; ?></td>
              <td class="tgl"><?= $row['tgl_lahir']; ?></td>
              <td class="id_jabatan"><?= $row['id_jabatan']; ?></td>
              <td class="foto"><img src="Storage/<?= $row['foto']; ?>"></td>
              <td class="keterangan"><?= $row['keterangan']; ?></td>
              <td class="Gender"><?= $row['jenis_kelamin']; ?></td>
              <td class="aksi">
                <a href="apps/edit.php?id=<?= $row['id']; ?>" name="edit" class="edit">Edit</a>
                <a href="apps/delete.php?id=<?= $row['id']; ?>" name="delete" class="delete">Delete</a>
              </td>
            </tr>
          </tbody>
          <?php endforeach; ?>

        </table>
      </main>
      <!-- End Main -->
    </div>
    <script src="Assets/Js/ajax.js"></script>
  </body>
</html>
