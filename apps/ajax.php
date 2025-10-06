<?php
    session_start();
  require_once __DIR__ . '/../database/db.php';

  if(!isset($_SESSION['access']) && $_SESSION['access'] !== true){
    echo "<script>
            alert('Sesi anda habis. Harap Login Terlebih Dahulu');
            window.location.href = 'apps/login.php';
        </script>";
  }

  // Ambil koneksi PDO
  $db = Database::getInstance()->getConnection();
  $sql = "
    SELECT * FROM pegawai 
    WHERE nama_pegawai LIKE :key1
    OR tgl_lahir LIKE :key2
    OR id_jabatan LIKE :key3
    OR keterangan LIKE :key4
    OR jenis_kelamin LIKE :key5
    ";

    $keyword = $_GET['search'];
    $like = "%{$keyword}%";

    $stmt = $db->prepare($sql);
    $stmt->bindValue(':key1', $like);
    $stmt->bindValue(':key2', $like);
    $stmt->bindValue(':key3', $like);
    $stmt->bindValue(':key4', $like);
    $stmt->bindValue(':key5', $like);
    $stmt->execute();

    $stmt->execute();
    $result = $stmt->fetchAll();
?>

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