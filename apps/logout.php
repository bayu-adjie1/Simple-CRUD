<?php
    session_start();

    // Hapus semua data session
    session_unset();  // Menghapus semua variabel dari session
    session_destroy(); // Mengakhiri session
    setcookie('access', '', time() - 3600, '/');

    echo "<script>
    alert('Kamu telah logout.');
    window.location.href = 'login.php';
    </script>";
exit;
