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

  // Tangkap ID
  $id = $_GET['id'];
  $db = Database::getInstance()->getConnection();
  $stmt = $db->prepare("SELECT * FROM pegawai WHERE id = :id");
  $stmt->bindParam(':id', $id);
  $stmt->execute();

  $data = $stmt->fetch(PDO::FETCH_ASSOC);


//   Cek Tombol
  if (isset($_POST['submit'])){
    $id;
    $nama = htmlspecialchars($_POST['nama']);
    $tgl = $_POST['tgl'];
    $id_jabatan = htmlspecialchars($_POST['id_jabatan']);
    $keterangan = htmlspecialchars($_POST['keterangan']);
    $gender = $_POST['gender'];

    // cek foto
    if ( $_FILES["foto"]["error"] == 4){
            $foto = $data["foto"];
        } else {
            // Upload Foto
            $foto = $_FILES['foto']['name'];
            // // Ambil Extensi File
            $fotoExtension = explode('.',$foto);
            $fotoExtension = end($fotoExtension);
            // Buat Nama Uniq
            $uniqName = uniqid();
            $uniqName .= '.';
            $uniqName .= $fotoExtension;
            // Simpan ke folder storage
            move_uploaded_file($_FILES['foto']['tmp_name'], "../Storage/" . $uniqName);
        }   
   

    // Simpan ke database
    $stmt = $db->prepare("UPDATE pegawai 
    SET nama_pegawai = :nama,
        tgl_lahir = :tgl,
        id_jabatan = :id_jabatan,
        foto = :foto,
        keterangan = :keterangan,
        jenis_kelamin = :gender
    WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':nama', $nama);
    $stmt->bindParam(':tgl', $tgl);
    $stmt->bindParam(':id_jabatan', $id_jabatan);
    $stmt->bindParam(':foto', $foto);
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
            <h1>Edit Data Pegawai</h1>
            <p>Ubah data pegawai, pastikan data yang dimasukan benar!!</p>
         </header>
        <!-- end header -->

        <!-- Form -->
         <form method="POST" enctype="multipart/form-data">
            <div class="input-field">
                <label for="nama">Nama Pegawai</label>
                <input type="text" name="nama" id="nama" placeholder="Nama Pegawai" autocomplete="off" value="<?= $data['nama_pegawai']; ?>">
            
            </div>
            
            <div class="input-field">
                <label for="tgl">Tanggal Lahir</label>
                <input type="date" name="tgl" id="tgl" placeholder="Tanggal Lahir" autocomplete="off" value="<?= $data['tgl_lahir']; ?>">
            </div>
            
            <div class="input-field">
                <label for="id_jabatan">ID Jabatan</label>
                <input type="text" name="id_jabatan" id="id_jabatan" placeholder="ID Jabatan" autocomplete="off" value="<?= $data['id_jabatan']; ?>">
            </div>
            
            <div class="input-field foto">
                <label for="foto">Foto</label>
                <img src="../Storage/<?= $data['foto']; ?>" alt="Foto">
                <input type="file" name="foto" id="foto" accept="image/*" value="<?= $data['foto']; ?>">
            </div>
            
            <div class="input-field">
                <label for="keterangan">Keterangan</label>
                <input type="text" name="keterangan" id="keterangan" placeholder="Keterangan Jabatan" autocomplete="off" value="<?= $data['keterangan']; ?>">
            </div>
            
            <div class="input-field gender">
                <label class="label">Jenis Kelamin</label>
                <div class="gender-choise">
                    <label class="label-value">
                        <input type="radio" name="gender" value="Pria" <?= ($data['jenis_kelamin'] == 'Pria') ? 'checked' : ''; ?>>
                        Pria
                    </label>
                    <label class="label-value">
                        <input type="radio" name="gender" value="Wanita" <?= ($data['jenis_kelamin'] == 'Wanita') ? 'checked' : ''; ?>>
                        Wanita
                    </label>
                </div>
                
                
            </div>
            
            <button type="submit" name="submit">Simpan</button>
            <div class="button">
                <a href="../index.php">Batal</a>
            </div>
        </form>
        <!-- End Form -->
    </div>
</body>
</html>