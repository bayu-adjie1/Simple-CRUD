<?php
    session_start();
    require_once __DIR__ . '/../database/db.php';

    if(!isset($_SESSION['access']) && $_SESSION['access'] !== true){
        echo "<script>
                alert('Sesi anda habis. Harap Login Terlebih Dahulu');
                window.location.href = 'login.php';
            </script>";
    }

    // Pastikan parameter id ada
    if (!isset($_GET['id'])) {
        echo "<script>
            alert('Parameter tidak ditemukan. Data gagal dihapus');
            window.location.href = '../index.php';
        </script>";

    }

    $id = $_GET['id'];

    try {
        // Koneksi ke database
        $db = Database::getInstance()->getConnection();

        // Query DELETE yang aman
        $stmt = $db->prepare("DELETE FROM pegawai WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        echo "<script>
            alert('Data berhasil dihapus');
            window.location.href = '../index.php';
        </script>";

    } catch (PDOException $e) {
        echo "Gagal menghapus data: " . $e->getMessage();
    }
?>
