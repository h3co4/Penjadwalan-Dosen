<?php
include_once("koneksi.php");
include_once("function.php");

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Logika halaman manajemen user di sini.

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - Transport Lokal</title>
  <link rel="icon" href="img/kemenperin.png" type="image/jpeg">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-qF7X53Ff0M3PZG5rYW6HY8Q7Hq3MNAq5E0V9+mo1Uhp3MgFF6ZZ3cIPj6Y87k8Gm" crossorigin="anonymous">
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
      width: 100%;
    }

    .sidebar {
      width: 250px;
      background: #0056D2;
      color: white;
      display: flex;
      flex-direction: column;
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
      font-size: 1rem;
      display: flex;
      align-items: center;
      padding: 10px;
      border-radius: 5px;
    }

    .menu a.active, .menu a:hover {
      background: #003EA0;
    }

    .icon {
      margin-right: 10px;
    }

    .main-content {
      flex: 1;
      padding: 30px;
      overflow-x: auto;
    }

    header h1 {
      font-size: 1.8rem;
      color: #0056D2;
      margin: 0;
    }

    .button {
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      font-family: 'Poppins', sans-serif;
      text-align: center;
      height: 42px;
      width: 130px;
      background-color: #0056D2;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .button:hover {
      background-color: #003EA0;
    }

    .edittombol {
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      font-family: 'Poppins', sans-serif;
      text-align: center;
      height: 42px;
      width: 200px;
      background-color: #0056D2;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .edittombol:hover {
      background-color: #003EA0;
    }

    .hapustombol {
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      font-family: 'Poppins', sans-serif;
      text-align: center;
      height: 42px;
      width: 90px;
      background-color:rgb(210, 0, 0);
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    .hapustombol:hover {
      background-color:rgb(160, 0, 0);
    }

    .table-container {
      background: white;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      margin-top: 20px;
      width: 100%;
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }

    th {
      background-color: #f1f1f1;
    }

    td .username {
      background-color: #0056D2;
      color: white;
      padding: 5px 10px;
      border-radius: 5px;
    }

    .delete-btn {
      background-color: #0056D2;
      color: white;
      border: none;
      padding: 8px 10px;
      border-radius: 5px;
      cursor: pointer;
    }

    .delete-btn:hover {
      background-color: #003EA0;
    }
  </style>
</head>
<body>
  <div class="container">
    <nav class="sidebar">
      <div class="sidebar-header"><h2>Transport Lokal</h2></div>
      <ul class="menu">
        <li><a href="beranda.php"><i class="icon">🏠</i> Dashboard</a></li>
        <li><a href="daftarsurattugas.php"><i class="icon">📋</i> Daftar Surat Tugas</a></li>
        <li><a href="#" class="active"><i class="icon">👤</i> Manajemen User</a></li>
        <li><a href="ubahpassword.php"><i class="icon">🔒</i> Ubah Password</a></li>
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
      <header>
        <h1>Manajemen User</h1>
        <p>Data Pengguna</p>
      </header>

      <div class="table-container">
      <a class="button" href="tambahuser.php">Tambah User</a>
        <table id="dataTable">
          <thead>
            <tr>
              <th>No</th>
              <th>Username</th>
              <th>Nama</th>
              <th>Jabatan</th>
              <th>Level</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
          <?php
                        $q = mysqli_query($koneksi, "SELECT * FROM account");
						$no=1;
            while ($row = mysqli_fetch_assoc($q)) {
              echo '<tr>';
              echo '<td>' . $no . '</td>';
              echo '<td>' . $row['username'] . '</td>';
              echo '<td>' . $row['nama'] . '</td>';
              echo '<td>' . $row['jabatan'] . '</td>';
              echo '<td>' . $row['level'] . '</td>';
              echo '<td><a class="hapustombol" href="userhapus.php?id=' . $row['id'] . '" onclick="return confirm(\'Yakin ingin hapus data user ini?\')">Hapus</a></td>';
              echo '</tr>';
              $no++;
          }
          

                        ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-oBWvFv9Kna0U6eSa+IglaS1Ryo4dPFT/BBfxXX4gLb/GP8FHyT5RSK6m3GV9l5Hx" crossorigin="anonymous"></script>
   <!-- Bootstrap core JavaScript -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>

<!-- Core plugin JavaScript -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

<!-- Custom scripts for all pages -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.1/js/sb-admin-2.min.js"></script>

<!-- Page level plugins -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script>
    
    <!-- Bootstrap Timepicker JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-timepicker/0.5.2/js/bootstrap-timepicker.min.js"></script>

    <!-- jQuery UI for Autocomplete -->
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- jQuery UI -->
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>

  <script>
    function renderTable() {
      const tableBody = document.getElementById('user-table');
      tableBody.innerHTML = '';
      users.forEach((user, index) => {
        const row = `<tr>
          <td>${index + 1}</td>
          <td><span class="username">${user.username}</span></td>
          <td>${user.nama}</td>
          <td>${user.jabatan}</td>
          <td>${user.level}</td>
          <td><button class="delete-btn" onclick="deleteUser(${index})">🗑️</button></td>
        </tr>`;
        tableBody.innerHTML += row;
      });
    }

    function deleteUser(index) {
      users.splice(index, 1);
      renderTable();
    }

    function addUser() {
      users.push({
        username: "newuser",
        nama: "Nama Baru",
        jabatan: "Jabatan Baru",
        level: "User"
      });
      renderTable();
    }

    renderTable();
  </script>
</body>
</html>
