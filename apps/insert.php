<?php
    session_start();
  require_once __DIR__ . '/../database/db.php';
  $db = Database::getInstance()->getConnection();

//   Sesions
  if(!isset($_SESSION['access']) && $_SESSION['access'] !== true){
    echo "<script>
            alert('Sesi anda habis. Harap Login Terlebih Dahulu');
            window.location.href = 'login.php';
        </script>";
  }

//   Cek Tombol
  if (isset($_POST['submit'])){
    $id = "";
    $nama = htmlspecialchars($_POST['nama']);
    $tgl = $_POST['tgl'];
    $id_jabatan = htmlspecialchars($_POST['id_jabatan']);
    $keterangan = htmlspecialchars($_POST['keterangan']);
    $gender = $_POST['gender'];

    // Upload Foto
    $foto = $_FILES['foto']['name'];
    // Ambil Extensi File
    $fotoExtension = explode('.',$foto);
    $fotoExtension = end($fotoExtension);
    // Buat Nama Uniq
    $uniqName = uniqid();
    $uniqName .= '.';
    $uniqName .= $fotoExtension;
    // Simpan ke folder storage
    move_uploaded_file($_FILES['foto']['tmp_name'], "../Storage/" . $uniqName);

    // Simpan ke database
    $stmt = $db->prepare("INSERT INTO pegawai (id, nama_pegawai, tgl_lahir, id_jabatan, foto, keterangan, jenis_kelamin) 
                          VALUES (:id, :nama, :tgl, :id_jabatan, :foto, :keterangan, :gender)");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':nama', $nama);
    $stmt->bindParam(':tgl', $tgl);
    $stmt->bindParam(':id_jabatan', $id_jabatan);
    $stmt->bindParam(':foto', $uniqName);
    $stmt->bindParam(':keterangan', $keterangan);
    $stmt->bindParam(':gender', $gender);
    $stmt->execute();

    echo "<script>
        alert('Data berhasil ditambahkan!'); 
        window.location.href='../index.php';
        </script>"
    ;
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
         <form method="POST" enctype="multipart/form-data">
            <div class="input-field">
                <label for="nama">Nama Pegawai</label>
                <input type="text" name="nama" id="nama" placeholder="Nama Pegawai" autocomplete="off" required>
            
            </div>
            
            <div class="input-field">
                <label for="tgl">Tanggal Lahir</label>
                <input type="date" name="tgl" id="tgl" placeholder="Tanggal Lahir" autocomplete="off" required>
            </div>
            
            <div class="input-field">
                <label for="id_jabatan">ID Jabatan</label>
                <input type="text" name="id_jabatan" id="id_jabatan" placeholder="ID Jabatan" autocomplete="off" required>
            </div>
            
            <div class="input-field foto">
                <label for="foto">Foto</label>
                <input type="file" name="foto" id="foto" accept="image/*" required>
            </div>
            
            <div class="input-field">
                <label for="keterangan">Keterangan</label>
                <input type="text" name="keterangan" id="keterangan" placeholder="Keterangan Jabatan" autocomplete="off" required>
            </div>
            
            <div class="input-field gender">
                <label class="label">Jenis Kelamin</label>
                <div class="gender-choise">
                    <label class="label-value">
                        <input type="radio" name="gender" value="Pria" required>
                        Pria
                    </label>
                    <label class="label-value">
                        <input type="radio" name="gender" value="Wanita">
                        Wanita
                    </label>
                </div>
                
                
            </div>
            
            <button type="submit" name="submit">Tambah Data</button>
            <div class="button">
                <a href="../index.php">Kembali</a>
            </div>
        </form>
        <!-- End Form -->
    </div>
</body>
</html>