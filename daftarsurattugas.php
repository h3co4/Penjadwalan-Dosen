<?php
include_once("koneksi.php");
include_once("function.php");

// Mulai session
session_start();

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['username'])) {
    // Jika tidak login, arahkan ke halaman login
    header("Location: login.php");
    exit();
}

$additionalSearch = "";

if(get('bulan') && !empty(get('bulan'))){
	$search = get('bulan');
  $additionalSearch .= " where month(date_created) = ".$search;
}

if(get('tahun') && !empty(get('tahun'))){
	$search = get('tahun');
  if (empty($additionalSearch)) {
    $additionalSearch .= ' where ';
  } else {
    $additionalSearch .= ' and ';
  }
  $additionalSearch .= "year(date_created) = ".$search;
}

if (get('keyword') && !empty(get('keyword'))) {
  $search = get('keyword');
  if (empty($additionalSearch)) {
    $additionalSearch .= ' where ';
  } else {
    $additionalSearch .= ' and ';
  }
  $additionalSearch .= "nama_pegawai like '%".$search."%'";
}
// if(get('nip')){
// 	$nip = get('nip');
// 	$ex = explode("-",get("nip"));
// 	$username = $ex[1];
// 	$tambah = " and b.username='$username'";
// }else{
// 	$nip ="Anda";
// 	$tambah = "";
// 	$username = $_SESSION['username'];
// }

// Nama pengguna yang login (opsional, jika disimpan di session)
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <link rel="icon" href="img/kemenperin.png" type="image/jpeg">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap4.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <title>Daftar Surat - Transport Lokal</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      margin: 0;
      display: flex;
      background: #f9f9f9;
    }
    .container {
      display: flex;
      width: 100vw;
      height: 100vh;
    }
    .sidebar {
      font-family: 'Poppins', sans-serif;
      height: 1195px;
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
      padding: 20px;
    }
    header h1 {
      font-size: 2rem;
      color: #0056D2;
      margin: 0;
    }
    .task-list {
      background: white;
      padding: 10px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
      margin-top: 20px;
      width: 100%;
    }
    .filters {
      display: flex;
      gap: 10px;
      margin-bottom: 20px;
    }
    .filters select, .filters input, button {
      padding: 10px;
      font-size: 1rem;
      width: auto;
    }
    .button {
      width: 30px;
      background-color: #0056D2;
      color: white;
      border: none;
      border-radius: 7px;
      cursor: pointer;
    }
    .button:hover {
      background-color: #003EA0;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 1rem;
    }
    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #ddd;
    }
    thead {
      background-color: #f1f1f1;
    }
    tr:nth-child(even) {
      background-color: #f9f9f9;
    }
    tr:hover {
      background-color: #e0e0e0;
    }
    #search-results {
      list-style: none;
      margin: 0;
      padding: 0;
      background: white;
      border: 1px solid #ddd;
      max-height: 200px;
      overflow-y: auto;
      position: absolute;
      width: 90%;
      display: none;
      z-index: 1000;
    }
    #search-results li {
      padding: 10px;
      cursor: pointer;
      border-bottom: 1px solid #ddd;
    }
    #search-results li:last-child {
      border-bottom: none;
    }
    #search-results li:hover {
      background: #f1f1f1;
    }

  </style>
</head>
<body>
  <div class="container">
    <nav class="sidebar">
      <div class="sidebar-header"><h1>Transport Lokal</h1></div>
      <div>Selamat datang, <?php echo htmlspecialchars($username); ?>!</div>
      <ul class="menu">
        <li><a href="beranda.php"><i class="icon">🏠</i> Dashboard</a></li>
        <li><a href="#" class="active"><i class="icon">📋</i> Daftar Surat Tugas</a></li>
        <li><a href="manajemenuser.php"><i class="icon">👤</i> Manajemen User</a></li>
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
        <h1>Daftar Surat Tugas</h1>
      </header>

      <div class="task-list">
        <form method="GET" action="">
      <h4 class="m-0 font-weight-bold text-primary">Data Tugas <?=$nip?></h4>
        <div class="filters">
          <div>Bulan :</div>
        <?php
        $bulann = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        echo '<select id="month-filter" name="bulan">';
        for ($i = 1; $i <= 12; $i++) {
            if ($i < 10) {
                echo '<option value="0' . $i . '" ' . ($i == $bulan ? 'selected' : '') . '>' . $bulann[$i] . '</option>';
            } else {
                echo '<option value="' . $i . '" ' . ($i == $bulan ? 'selected' : '') . '>' . $bulann[$i] . '</option>';
            }
        }
        echo '</select>';
    ?>
          <input type="number" name="tahun" value="<?=$tahun?>" placeholder="tahun">
          
          <!-- Form Pencarian -->
          <input type="text" name="keyword" id="keyword" placeholder="Cari nama atau username..." style="flex: 0.9;">
          <ul id="search-results"></ul>
         <input type="submit" value="Filter" class="button">


         
          </form>
        </div>

        <table class="table table-bordered" id="dataTable">
          <thead>
            <tr>
              <th>No</th>
              <th>Tanggal Pelaksanaan</th>
              <th>Nama Pegawai</th>
              <th>Tempat dan Tujuan</th>
              <th>Pembuat</th>
            </tr>
          </thead>
          <tbody>
            <!-- 
                1. query baru
                2. cocokin db sama kolom
            -->
          <?php
                // $query = "
                //     SELECT a.tgl, c.kegiatan, c.tempat, b.username, c.updater 
                //     FROM surat_pegawai a 
                //     JOIN account b ON a.id_account = b.id 
                //     JOIN surat c ON a.id_surat = c.id_surat 
                //     WHERE b.username = '$username' 
                //       AND MONTH(a.tgl) = $bulan 
                //       AND YEAR(a.tgl) = $tahun 
                //       $tambah
                // ";
                $query = "SELECT * FROM surat".$additionalSearch;
                // var_dump($query);die;
                $result = mysqli_query($koneksi, $query);
                $no = 1;

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo '<tr>';
                        echo '<td>' . $no . '</td>';
                        echo '<td>' . tgl_indo($row['tgl_mulai']) . '-' . tgl_indo($row['tgl_selesai']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['nama_pegawai']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['kegiatan']) . htmlspecialchars($row['tempat']) .' '. htmlspecialchars($row['deskripsi']) . '</td>';
                        echo '<td>' . getSingleValDB("account", "username", $row['updater'], "nama") . '</td>';
                        echo '</tr>';
                        $no++;
                    }
                } else {
                    echo '<tr><td colspan="4">Tidak ada data yang ditemukan.</td></tr>';
                }
                ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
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
    $(document).ready(function() {
        $('.js-example-basic-multiple').select2({
            dropdownAutoWidth: true
        });
    });
</script>

  <script type="text/javascript">
  $(function() {
     $( "#keyword" ).autocomplete({
       source: 'search.php',
     });
  });
</script>
<!-- Page level custom scripts -->
<script src="https://cdn.datatables.net/plug-ins/1.11.5/features/demo/datatables-demo.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js" integrity="sha512-VEd+nq25CkR676O+pLBnDW09R7VQX9Mdiij052gVCp5yVH3jGtH70Ho/UUv4mJDsEdTvqRCFZg0NKGiojGnUCw==" crossorigin="anonymous"></script>
<script>
    <?php
    toastr_show();
    ?>
</script>
<script>
document.getElementById('keyword').addEventListener('input', function () {
    const keyword = this.value.trim();

    // Jika input kosong, sembunyikan hasil
    if (keyword === '') {
        document.getElementById('search-results').style.display = 'none';
        document.getElementById('search-results').innerHTML = '';
        return;
    }

    // Fetch hasil pencarian
    fetch(`searchnama_pegawai.php?keyword=${encodeURIComponent(keyword)}`)
        .then(response => response.json())
        .then(data => {
            const results = document.getElementById('search-results');
            results.innerHTML = '';

            if (data.length > 0) {
                data.forEach(item => {
                    const li = document.createElement('li');
                    li.style.padding = '10px';
                    li.style.cursor = 'pointer';
                    li.style.borderBottom = '1px solid #ccc';
                    li.textContent = `${item.nama_pegawai} (${item.keterangan_surat})`;
                    li.addEventListener('click', () => {
                        document.getElementById('keyword').value = item.nama_pegawai;
                        results.style.display = 'none';
                    });
                    results.appendChild(li);
                });
                results.style.display = 'block';
            } else {
                results.innerHTML = '<li style="padding: 10px; color: red;">Data tidak ditemukan</li>';
                results.style.display = 'block';
            }
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });
});


</script>
</body>
</html>
