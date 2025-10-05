<?php
  require_once __DIR__ . '/../database/db.php';

  // Ambil koneksi PDO
  $db = Database::getInstance()->getConnection();

  // cek tekan tombol
  if (isset($_POST['submit'])){
    $username = $_POST['username'];
    $pass = $_POST['password'];
    $confpass = $_POST['passwordConfirm'];

    $stmt = $db->prepare("SELECT * FROM user WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if(!$user){
      if($pass == $confpass){
        $newPass = password_hash($pass, PASSWORD_DEFAULT);
        
        $stmt = $db->prepare("INSERT INTO user (username, password) VALUES (:username, :password)");
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $newPass);
        $stmt->execute();

        echo "<script>
            alert('Registrasi sukses, silahkan login ke akun anda!!');
            window.location.href = 'login.php';
        </script>";

      }else {
        echo "<script>
            alert('Password tidak cocok');
        </script>";
      }
    }else{
      echo "<script>
            alert('Username telah digunakan');
        </script>";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <!-- CSS -->
    <link rel="stylesheet" href="../Assets/Styles/form.css" />
  </head>
  <body>
    <div class="container-register">
      <!-- Header -->
      <header>
        <h1>Register</h1>
        <p>Halo Selamat Datang, Silahkan Daftar Terlebih Dahulu</p>
      </header>
      <!-- End Header -->

      <!-- Form -->

      <div class="form">
        <form method="post">
          <input
            type="text"
            name="username"
            placeholder="Masukan Username"
            autocomplete="off"
            required
          />
          <input
            type="password"
            name="password"
            placeholder="Masukan Password"
            autocomplete="off"
            required
          />
          <input
            type="password"
            name="passwordConfirm"
            placeholder="Masukan Konfirmasi Password"
            autocomplete="off"
            required
          />

          <div class="button">
            <button type="submit" name="submit">Daftar</button>
          </div>
        </div>

        <div class="button-switch">
          Sudah punya akun?
          <a href="login.php">Login</a>
        </div>
      </form>
      <!-- End Form -->
    </div>
  </body>
</html>
