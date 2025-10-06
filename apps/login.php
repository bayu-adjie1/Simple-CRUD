<?php
  session_start();
  require_once __DIR__ . '/../database/db.php';

  if (isset($_COOKIE['access']) && $_COOKIE['access'] == "true"){
    $_SESSION['access'] = true;
    echo "<script>
            window.location.href = '../index.php';
        </script>";
  }

  // Ambil koneksi PDO
  $db = Database::getInstance()->getConnection();

  // cek tekan tombol
  if (isset($_POST['submit'])){
    $username = $_POST['username'];
    $pass = $_POST['password'];
    
    $stmt = $db->prepare("SELECT * FROM user WHERE username = :username");
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user){
      if(password_verify($pass, $user['password'])){
        if(isset($_POST['remember'])){
          setcookie('access', 'true', time() + 600, '/');
        }
        $_SESSION['access'] = true;
        // $_SESSION['username'] = $user['username'];
        echo "<script>
            window.location.href = '../index.php';
        </script>";
      } else {
        echo "<script>
            alert('Password masih salah, harap masukan password dengan benar');
        </script>";
      }
    } else {
      echo "<script>
            alert('Gagal masuk, username tidak tersedia');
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
    <div class="container">
      <!-- Header -->
      <header>
        <h1>Login</h1>
        <p>Halo Selamat Datang Kembali, Silahkan Login Terlebih Dahulu</p>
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

          <div class="button">
              <button type="submit" name="submit">Login</button>
            </div>
          </div>

          <div class="remember-me">
            <input type="checkbox" name="remember" id="remember" />
            <label for="remember">Remember me?</label>
          </div>

          <div class="button-switch">
            Belum punya akun?
            <a href="register.php">Daftar</a>
          </div>
        </form>
        

      <!-- End Form -->
    </div>
  </body>
</html>
