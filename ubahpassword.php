<?php
session_start();
include_once("koneksi.php"); // Pastikan file koneksi ke database sudah benar

// Periksa apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Proses perubahan password
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_SESSION['username'];
    $newPassword = $_POST['newPassword'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    // Validasi input
    if (empty($newPassword) || empty($confirmPassword)) {
        $message = 'Silakan isi semua kolom password.';
    } elseif ($newPassword !== $confirmPassword) {
        $message = 'Password baru dan konfirmasi password tidak cocok.';
    } else {
        // Hash password baru
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

        // Update password di database
        $query = "UPDATE account SET password = ? WHERE username = ?";
        $stmt = $koneksi->prepare($query);

        if ($stmt) {
            $stmt->bind_param("ss", $hashedPassword, $username);
            if ($stmt->execute()) {
                // Berhasil mengubah password
                session_destroy();
                header("Location: login.php");
                exit();
            } else {
                $message = 'Gagal mengubah password. Coba lagi.';
            }
            $stmt->close();
        } else {
            $message = 'Terjadi kesalahan saat memproses permintaan.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ubah Password</title>
  <link rel="icon" href="img/kemenperin.png" type="image/jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      display: flex;
      background: #f9f9f9;
    }
    .container {
      display: flex;
      height: 100vh;
    }
    .sidebar {
      width: 250px;
      background: #0056D2;
      color: white;
      padding: 20px;
    }
    .sidebar-header {
      font-size: 1.5rem;
      font-weight: 600;
      text-align: center;
      margin-bottom: 30px;
    }
    .menu {
      list-style: none;
      padding: 0;
    }
    .menu li {
      margin-bottom: 15px;
    }
    .menu a {
      color: white;
      text-decoration: none;
      display: block;
      padding: 10px;
      border-radius: 5px;
    }
    .menu a:hover, .menu a.active {
      background: #003EA0;
    }
    .main-content {
      flex: 1;
      padding: 20px;
    }
    .form-container {
      background: white;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      width: 550%;
      height: 50%;
      margin: auto;
    }
    .form-container h2 {
      text-align: center;
      color: #0056D2;
      margin-bottom: 20px;
    }
    .form-group {
      margin-bottom: 15px;
    }
    .form-group label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    .form-group input {
      width: 100%;
      padding: 10px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .form-group button {
      width: 100%;
      padding: 10px;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      font-size: 16px;
      cursor: pointer;
    }
    .form-group button:hover {
      background: #218838;
    }
    .message {
      color: red;
      text-align: center;
      margin-bottom: 15px;
    }
  </style>
</head>
<body>
  <div class="container">
    <nav class="sidebar">
      <div class="sidebar-header"><h2>Transport Lokal<h2></div>
      <ul class="menu">
        <li><a href="beranda.php"><i class="icon">🏠</i> Dashboard</a></li>
        <li><a href="daftarsurattugas.php"><i class="icon">📋</i> Daftar Surat Tugas</a></li>
        <li><a href="manajemenuser.php"><i class="icon">👤</i> Manajemen User</a></li>
        <li><a href="#" class="active"><i class="icon">🔒</i> Ubah Password</a></li>
        <li>
  <a href="logout.php" onclick="return confirmLogout();">
    <i class="icon">🚪</i> Logout
  </a>
</li>

<script>
  function confirmLogout() {
    return confirm("Apakah Anda yakin ingin logout?");
  }
</script>
      </ul>
    </nav>

    <div class="main-content">
      <div class="form-container">
        <h2>Ubah Password</h2>
        <?php if (!empty($message)) : ?>
          <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>
        <form method="POST" action="">
          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" readonly>
          </div>
          <div class="form-group">
            <label for="newPassword">Password Baru</label>
            <input type="password" name="newPassword" id="newPassword" placeholder="Masukkan password baru" required>
          </div>
          <div class="form-group">
            <label for="confirmPassword">Konfirmasi Password Baru</label>
            <input type="password" name="confirmPassword" id="confirmPassword" placeholder="Konfirmasi password baru" required>
          </div>
          <div class="form-group">
            <button type="submit">Ubah Password</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</body>
</html>

